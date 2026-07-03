<div class="card-body">
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form method="post" action="{{ URL::to('admin/save_pickup') }}" id="pickupForm">
        @csrf
        <table id="dynamicTable" class="table">
            <thead>
                <tr>
                    <th>Pickup Area</th>
                    <th>Pickup Address</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <!-- Initial row will be added dynamically -->
            </tbody>
        </table>
       
        <button type="reset" class="btn btn-secondary" id="resetBtn">Reset</button>
        <button type="submit" class="btn btn-primary float-right">Submit</button>
    </form>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function () {
        const table = document.getElementById('dynamicTable').querySelector('tbody');
        const resetBtn = document.getElementById('resetBtn');
        const form = document.getElementById('pickupForm');

        // Add initial row without a delete button
        const addInitialRow = () => {
            const newRow = document.createElement('tr');
            newRow.innerHTML = `
                <td>
                    <input class="form-control" placeholder="Enter Pickup Area" required name="pickup_area[]" type="text">
                </td>
                <td>
                    <textarea class="form-control" placeholder="Enter Pickup Address" required name="pickup_address[]" style="height: 40px;"></textarea>
                </td>
                <td>
                    <button type="button" class="btn btn-success addRow">Add Row</button>
                </td>
            `;
            table.appendChild(newRow);
        };

        // Add the initial row on page load
        addInitialRow();

        // Reset the form
        resetBtn.addEventListener('click', () => {
            while (table.rows.length > 0) {
                table.deleteRow(0);
            }
            addInitialRow();
        });

        // Add and delete rows
        table.addEventListener('click', function (e) {
            if (e.target.classList.contains('addRow')) {
                const newRow = document.createElement('tr');
                newRow.innerHTML = `
                    <td>
                        <input class="form-control" placeholder="Enter Pickup Area" required name="pickup_area[]" type="text">
                    </td>
                    <td>
                        <textarea class="form-control" placeholder="Enter Pickup Address" required name="pickup_address[]" style="height: 40px;"></textarea>
                    </td>
                    <td>
                        <button type="button" class="btn btn-danger deleteRow">Delete</button>
                        <button type="button" class="btn btn-success addRow">Add Row</button>
                    </td>
                `;
                table.appendChild(newRow);
            } else if (e.target.classList.contains('deleteRow')) {
                const row = e.target.closest('tr');
                // Ensure the first row is not deletable
                if (row.rowIndex > 1) {
                    row.remove();
                }
            }
        });

        // Validate before form submission
        form.addEventListener('submit', function (e) {
            const areas = document.querySelectorAll('input[name="pickup_area[]"]');
            const addresses = document.querySelectorAll('textarea[name="pickup_address[]"]');
            const seen = {};  // Object to track unique combinations
            let duplicateFound = false;

            // Loop through the rows to check for duplicates
            for (let i = 0; i < areas.length; i++) {
                const area = areas[i].value.trim();
                const address = addresses[i].value.trim();

                // Skip empty fields
                if (!area || !address) continue;

                // Combine area and address to check for duplicates
                const combination = area + '|' + address;

                // If combination exists in 'seen', show an alert
                if (seen[combination]) {
                    duplicateFound = true;
                    break; // Exit loop as we found a duplicate
                }

                seen[combination] = true;  // Mark this combination as seen
            }

            if (duplicateFound) {
                e.preventDefault();  // Prevent form submission
                alert('This area and address combination has already been added!');
                return; // Exit to prevent server-side check
            }

            // Server-side validation for existing records
            e.preventDefault(); // Prevent form submission until server validation completes

            const promises = []; // Array to hold AJAX promises
            let serverDuplicateFound = false;

            // Check each area and address pair against the server
            for (let i = 0; i < areas.length; i++) {
                const area = areas[i].value.trim();
                const address = addresses[i].value.trim();

                // Skip empty rows
                if (!area || !address) continue;

                // Create an AJAX promise
                const promise = new Promise((resolve) => {
                    $.ajax({
                        url: '{{ route('admin.check-existing-pickup') }}',
                        type: 'POST',
                        data: {
                            _token: '{{ csrf_token() }}',
                            pickup_area: area,
                            pickup_address: address
                        },
                        success: function (response) {
                            if (response.exists) {
                                serverDuplicateFound = true;
                                alert(`This Address already exists.`);
                            }
                            resolve(); // Mark this AJAX call as resolved
                        },
                        error: function () {
                            alert('An error occurred while checking for existing pickup points.');
                            resolve(); // Resolve even on error to avoid hanging the process
                        }
                    });
                });

                promises.push(promise); // Add the promise to the array
            }

            // Wait for all AJAX calls to complete
            Promise.all(promises).then(() => {
                if (!serverDuplicateFound) {
                    // If no duplicates on the server, submit the form
                    form.submit();
                }
            });
        });
    });
</script>
