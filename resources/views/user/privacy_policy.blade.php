@extends('user.layouts.layout', ['visible' => true])
@section('content')
<!--=====================================-->
<!--=          Banner Start       		=-->
<!--=====================================-->
<section class="breadcrumbs-banner">
    <div class="container">
        <div class="breadcrumbs-area">
            <h1>Privacy Policy</h1>
            <ul>
                <li>
                    <a href="{{ route('user.home') }}">Home</a>
                </li>
                <li>Privacy Policy</li>
            </ul>
        </div>
    </div>
    <div class="breadcrumb-animate-img" data-sal="slide-up" data-sal-duration="1000">
        <img src="{{ asset('assets/user/media/figure/breadcrumb_img.png') }}" alt="img">
    </div>
</section>

<!--=====================================-->
<!--=         About Us Start       		=-->
<!--=====================================-->
<section class="about-us">
    <div class="container">
        <div class="row no-gutters">
            <div class="col-lg-12">
                <div class="about-us-content">
                    <div class="item-subtitle">Privacy Policy</div>
                    
                    <p>- The client should pre-approve the contract details like number of pages, numbers of words per page, period of work, deadline, payment terms, etc., 
                        for content writing through email before the commencement of work.</p>
                    <p>
                        - The client should provide the subject matter by providing the keywords, topical heads, paragraph heads (if needed), scope of the work, roadmap, etc.,
                    </p>
                    <p>
                        - Specific information such as the company particulars, history, founders names, management teams, statistics, 
                        dimensions, product information, market information, product or service advantages, USPs, images, etc., 
                        before the commencement of the work.
                    </p> 
                    <p>
                        - For the physical appearance and chatting time, the company charges extra amount according to the nature of work and hours spent.
                    </p>
                    <p>
                        - The client should provide all the necessary reference web links or books needed for the content writing work or any work undertaken by us.
                    </p>
                    <p>
                        - We do not change the deadlines on account of any reasons. In special cases, if we so agree, extra charges which are mutually agreed will be in force.
                    </p>
                    <p>
                        - For all the legal issues emanating between any parties concerned, the jurisdiction will be Coimbatore city (INDIA) only.
                    </p>
                    <p>
                        - For unnecessary, unwanted and false charges, the petitioner should indemnify <b>www.brandingwall.com</b> of all legal charges and pay additional compensations.
                    </p>
                    <p>
                        - No viewer/reader/client/customer should reproduce the contents of <b>www.brandingwall.com</b>in any form in any media without the written permission of <b>www.brandingwall.com</b>.
                    </p>
                    <p>
                        - No content from <b>www.brandingwall.com</b> should be copied, altered, misused, duplicated for any purposes including commercial, educational or any other activity.
                    </p>
                    <p>
                        - The client should not deal directly with the professionals/staff members representing on behalf of <b>www.brandingwall.com</b> commercially for future or present work at least for a period of one year with regard to the same services offered by <b>www.brandingwall.com</b>.
                    </p>
                    <p>
                        - The Listings, Offers and Ads will not go live until and unless the payment due is cleared. 
                    </p>
                    <p>- The client cannot claim damages/compensation for any loss caused due to the delay in delivery of agreed service by <b>www.brandingwall.com</b>.</p>
                    <p>- Due to unavoidable reasons and circumstances arising due to sudden and unexpected developments such as health conditions, loss of persons, non-availability of persons, communication failures, natural calamities, etc., the client’s orders may be cancelled/delayed and in such cases, the client cannot claim damages for incurred or presumed loss. <b>www.brandingwall.com</b> does not return the amount that was already paid or billed for completed portions of work and the client should pay his/her dues for completed portions of work.</p>
                    <p>- The client cannot ask for refund of money citing quality issues. Due diligence should be adopted by the client even before agreeing to the order. If if he/she withdraws in the middle the payment due for the completed portions of the work should be honoured. Any violation in this regard will be deemed illegal on the part of the client and he/she will be liable to legal damages.</p>
                </div>
            </div>
           
        </div>
    </div>
</section>

@endsection
