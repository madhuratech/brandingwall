{{ Form::open(['route' => 'user.news-feed', 'method' => 'GET', 'id' => 'user-feed-search']) }}
<div class="newsfeed-search">
    <ul class="member-list">
        <li class="active-member">
            <a href="#">
                <span class="member-icon">
                    <i class="icofont-users"></i>
                </span>
                <span class="member-text">
                    Total Posts:
                </span>
                <span class="member-count">{{ $articles->total() }}</span>
            </a>
        </li>
    </ul>
    <ul class="search-list">
        <li class="search-filter">
            <button class="drop-btn" type="button">
                <i class="icofont-abacus-alt"></i>
            </button>
            <div class="drop-menu">
                <select class="select2" id="article_type_search">
                    <option value="">--Everything--</option>
                    @foreach (articleTypes() as $key => $item)
                        <option value="{{ $key }}">{{ $item }}</option>
                    @endforeach
                </select>
            </div>
        </li>
        <li class="search-input">
            <button class="drop-btn" type="button">
                <i class="icofont-search"></i>
            </button>
            <div class="drop-menu">
                <div class="input-group">
                    <input type="text" class="form-control keywordAutoSelect" id="keyword_search" placeholder="Search....">
                    <div class="input-group-append">
                        <button class="search-btn" id="search-keyword" type="button"><i class="icofont-search-1"></i></button>
                    </div>
                </div>
            </div>
        </li>
    </ul>
</div>
{{ Form::close() }}
