<form method="get" action="{{URL::to('/emart_flash_sale')}}">
    @csrf
<div class="newsfeed-search d-flex justify-content-end">
    
    <ul class="search-list">
       
        <li class="search-input" >
            <button class="drop-btn" type="button">
                <i class="icofont-search"></i>
            </button>
            <div class="drop-menu">
                <div class="input-group">
                    <input type="text" class="form-control keywordAutoSelect" name="keyword" id="keyword_search" placeholder="Search....">
                    
                    <div class="input-group-append ">
                        <button class="search-btn" id="search-keyword" type="button"><i class="icofont-search-1"></i></button>
                    </div>
                  
                </div>
            </div>
        </li>
    </ul>
</div>
</form>