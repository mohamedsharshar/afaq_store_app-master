<div class="col-xl-3 wow fadeInUp">
    <div class="dashboard_sidebar">
        <div class="dashboard_sidebar_area">
            <div class="dashboard_sidebar_user">
                <div class="img">
                    <img src="{{ Auth::user('site')->getFirstMediaUrl('profile_photos', 'thumb') ?: asset('site/assets/images/dashboard_user_img.jpg') }}" alt="dashboard"
                        class="img-fluid w-100" id="profile_photo_preview">
                    <label for="profile_photo"><i class="far fa-camera"></i></label>
                    <input type="file" id="profile_photo" hidden accept="image/*">
                </div>
                <h3>{{ Auth::user('site')->name }}</h3>
                <p>{{ Auth::user('site')->email }}</p>
            </div>

            <div class="dashboard_sidebar_menu">
                <ul>
                    <li>
                        <p>لوحة التحكم</p>
                    </li>
                    <li>
                        <a   class="@if(Route::is('user_dashboard')) active @endif" href="{{route('user_dashboard')}}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12" />
                                </svg>
                            </span>
                            {{ __('ms_lang.overview') }}
                        </a>
                    </li>
                    <li>
                        <a class="@if(Route::is('user_orders')) active @endif" href="{{route('user_orders')}}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 10.5V6a3.75 3.75 0 1 0-7.5 0v4.5m11.356-1.993 1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 0 1-1.12-1.243l1.264-12A1.125 1.125 0 0 1 5.513 7.5h12.974c.576 0 1.059.435 1.119 1.007ZM8.625 10.5a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Zm7.5 0a.375.375 0 1 1-.75 0 .375.375 0 0 1 .75 0Z" />
                                </svg>
                            </span>
                            الطلبات
                        </a>
                    </li>



                    <li>
                        <p>اعدادات الحساب </p>
                    </li>
                    <li>
                        <a class="@if(Route::is('profile')) active @endif" href="{{route('profile')}}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 6a3.75 3.75 0 1 1-7.5 0 3.75 3.75 0 0 1 7.5 0ZM4.501 20.118a7.5 7.5 0 0 1 14.998 0A17.933 17.933 0 0 1 12 21.75c-2.676 0-5.216-.584-7.499-1.632Z" />
                                </svg>
                            </span>
                            الملف الشخصي
                        </a>
                    </li>
                    <li>
                        <a class="@if(Route::is('user_addresses')) active @endif" href="{{route('user_addresses')}}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15 10.5a3 3 0 1 1-6 0 3 3 0 0 1 6 0Z" />
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1 1 15 0Z" />
                                </svg>
                            </span>
                            العناوين
                        </a>
                    </li>
                    <li>
                        <a  class="@if(Route::is('user_wishlist')) active @endif" href="{{route('user_wishlist')}}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z" />
                                </svg>
                            </span>
                            المفضلة
                        </a>
                    </li>

                    <li>
                        <a  class="@if(Route::is('password.confirm')) active @endif" href="{{ route('password.confirm') }}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" />
                                </svg>
                            </span>
                            تغيير كلمة المرور
                        </a>
                    </li>
                    <li>
                    <a href="{{ route('logout') }}">
                            <span>
                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                    stroke-width="1.5" stroke="currentColor" class="size-6">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M8.25 9V5.25A2.25 2.25 0 0 1 10.5 3h6a2.25 2.25 0 0 1 2.25 2.25v13.5A2.25 2.25 0 0 1 16.5 21h-6a2.25 2.25 0 0 1-2.25-2.25V15m-3 0-3-3m0 0 3-3m-3 3H15" />
                                </svg>
                            </span>
                            تسجيل الخروج
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        const profilePhotoInput = document.getElementById('profile_photo');
        const profilePhotoLabel = document.querySelector('label[for="profile_photo"]');
        const profilePhotoPreview = document.getElementById('profile_photo_preview');

        if (profilePhotoInput && profilePhotoLabel) {
            profilePhotoInput.addEventListener('change', function() {
                if (this.files && this.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(e) {
                        profilePhotoPreview.src = e.target.result;
                    }
                    reader.readAsDataURL(this.files[0]);

                    uploadProfilePhoto(this.files[0]);
                }
            });
        }

        function uploadProfilePhoto(file) {
            const formData = new FormData();
            formData.append('profile_photo', file);
            formData.append('_token', '{{ csrf_token() }}');

            profilePhotoLabel.innerHTML = '<i class="fas fa-spinner fa-spin"></i>';

            fetch('{{ route("profile.update-photo") }}', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    toastr.success(data.message);
                    if (profilePhotoPreview) {
                        profilePhotoPreview.src = data.profile_photo_url + '?t=' + new Date().getTime();
                    }
                    setTimeout(() => {
                        window.location.reload();
                    }, 1000);
                } else {
                    toastr.error(data.message);
                    if (profilePhotoPreview) {
                        profilePhotoPreview.src = '{{ Auth::user("site")->profile_photo_url }}';
                    }
                }
            })
            .catch(error => {
                toastr.error('حدث خطأ أثناء رفع الصورة');
                if (profilePhotoPreview) {
                    profilePhotoPreview.src = '{{ Auth::user("site")->profile_photo_url }}';
                }
            })
            .finally(() => {
                profilePhotoLabel.innerHTML = '<i class="far fa-camera"></i>';
                profilePhotoInput.value = '';
            });
        }
    });
</script>
