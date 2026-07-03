@extends('user.layouts.layout', ['visible' => true])
<meta name="csrf-token" content="{{ csrf_token() }}">
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card">
                <div class="card-header">{{ __('Service Request Form') }}</div>

                <div class="card-body">
                    <form id="serviceForm" method="POST">
                        @csrf
                        <input type="hidden" name="service_request_id" id="service_request_id">

                        <div class="form-group">
                            <label for="name">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="email">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="phone">Phone</label>
                            <input type="text" name="phone" class="form-control" required>
                        </div>

                        <div class="form-group mt-3">
                            <label for="service">Service</label>
                            <select name="service" class="form-control" required>
                                <option value="" disabled selected>Select Service</option>
                                <option value="Strategic Planning">Strategic Planning</option>
                                <option value="Business Transformation">Business Transformation</option>
                                <option value="Financial Advisory">Financial Advisory</option>
                                <option value="Human Resources">Human Resources</option>
                                <option value="Technology Consulting">Technology Consulting</option>
                            </select>
                        </div>

                        <div class="form-group mt-3">
                            <label for="amount">Amount (INR)</label>
                            <input type="number" name="amount" class="form-control" min="1" required>
                        </div>

                        <div class="alert alert-danger mt-3" id="errorMessage" style="display: none;"></div>
                        <div class="alert alert-success mt-3" id="successMessage" style="display: none;"></div>

                        <div class="form-group mt-4">
                            <button type="button" id="rzp-button" class="btn btn-primary w-100">
                                Proceed to Payment
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://checkout.razorpay.com/v1/checkout.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const form = document.getElementById('serviceForm');
    const rzpButton = document.getElementById('rzp-button');
    const errorMessage = document.getElementById('errorMessage');
    const successMessage = document.getElementById('successMessage');

    rzpButton.addEventListener('click', function(e) {
        e.preventDefault();
        
        // Validate form
        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        // Show loading state
        rzpButton.disabled = true;
        rzpButton.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Processing...';

        // Hide messages
        errorMessage.style.display = 'none';
        successMessage.style.display = 'none';

        // Create order
        fetch("create-razorpay-order", {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({
                name: form.name.value,
                email: form.email.value,
                phone: form.phone.value,
                service: form.service.value,
                amount: form.amount.value
            })
        })
        .then(response => response.json())
        .then(data => {
            rzpButton.disabled = false;
            rzpButton.innerHTML = 'Proceed to Payment';

            if (data.error) {
                errorMessage.textContent = data.error;
                errorMessage.style.display = 'block';
                return;
            }

            // Store service request ID
            document.getElementById('service_request_id').value = data.service_request_id;

            // Razorpay options
            const options = {
                key: "{{ config('services.razorpay.key') }}",
                amount: data.amount,
                currency: data.currency,
                name: "Your Company Name",
                description: "Payment for " + form.service.value,
                order_id: data.id,
                handler: function(response) {
                    // Handle successful payment
                    handlePaymentSuccess(response);
                },
                prefill: {
                    name: form.name.value,
                    email: form.email.value,
                    contact: form.phone.value
                },
                theme: {
                    color: "#3399cc"
                },
                modal: {
                    ondismiss: function() {
                        // Handle payment failure when modal is closed
                        handlePaymentFailure(data.id);
                    }
                }
            };

            const rzp = new Razorpay(options);
            rzp.open();
        })
        .catch(error => {
            rzpButton.disabled = false;
            rzpButton.innerHTML = 'Proceed to Payment';
            errorMessage.textContent = 'Error processing request. Please try again.';
            errorMessage.style.display = 'block';
            console.error('Error:', error);
        });
    });

    function handlePaymentSuccess(response) {
        const formData = new FormData(form);
        formData.append('razorpay_payment_id', response.razorpay_payment_id);
        formData.append('razorpay_order_id', response.razorpay_order_id);
        formData.append('razorpay_signature', response.razorpay_signature);

        fetch("/razorpay.payment.success", {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                successMessage.textContent = data.message;
                successMessage.style.display = 'block';
                form.reset();
            } else {
                errorMessage.textContent = data.error || 'Payment verification failed.';
                errorMessage.style.display = 'block';
            }
        })
        .catch(error => {
            errorMessage.textContent = 'Error verifying payment. Please contact support.';
            errorMessage.style.display = 'block';
        });
    }

    function handlePaymentFailure(orderId) {
        const formData = new FormData();
        formData.append('razorpay_order_id', orderId);
        formData.append('service_request_id', document.getElementById('service_request_id').value);

        fetch("/razorpay.payment.failure", {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            errorMessage.textContent = data.message;
            errorMessage.style.display = 'block';
        });
    }
});
</script>
@endsection