<div>
    <a href="{{route('user_wishlist')}}">


        <b>
            <img src="{{ asset('site/assets/images/love_black.svg') }}" alt="Wishlist" class="img-fluid">
        </b>
        <span>{{$favorites->count()}}</span>
    </a>
</div>