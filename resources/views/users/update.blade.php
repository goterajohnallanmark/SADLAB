@extends('layouts.master')
@section('title')
    User Management | Update
@endsection
@section('content')
    <div class="xl:col-span-6 col-span-12">
        <div class="md:flex block items-center justify-between mb-6 mt-[2rem]  page-header-breadcrumb">
            <div class="my-auto">
                <h5 class="page-title text-[1.3125rem] font-medium text-defaulttextcolor mb-0">Users</h5>
                <nav>
                    <ol class="flex items-center whitespace-nowrap min-w-0">
                        <li class="text-[12px]"> <a class="flex items-center text-primary hover:text-primary"
                                href="{{ route('users.index') }}">
                                Users <i
                                    class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a> </li>
                        <li class="text-[12px]"> <a class="flex items-center text-textmuted"
                                href="{{ route('users.index') }}">Index <i
                                    class="ti ti-chevrons-right flex-shrink-0 mx-3 overflow-visible text-textmuted rtl:rotate-180"></i>
                            </a> </li>
                        <li class="text-[12px]"> <a class="flex items-center text-textmuted"
                                href="{{ route('users.edit', $user->id) }}">Edit
                            </a> </li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="grid grid-cols-12 gap-6 text-defaultsize">
            <div class="xl:col-span-12 col-span-12">
                <div class="box">
                    <div class="box-header flex justify-between">
                        <div class="box-title">
                            Edit User
                        </div>
                        <div class="prism-toggle">
                            <button class="ti-btn !py-1 !px-2 ti-btn-primary !text-[0.75rem] !font-medium">Show Code<i
                                    class="ri-code-line ms-2 d-inline-block align-middle"></i></button>
                        </div>
                    </div>
                    <div class="box-body">
                        @if ($errors->any())
                            <div id="errorAlert" style="color: red; padding: 10px; margin-bottom: 20px;">
                            <strong>Errors:</strong>
                        <ul>
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                        </ul>
                    </div>
                    <script>
                        setTimeout(function() {
                            var errorAlert = document.getElementById('errorAlert');
                            if (errorAlert) {
                                errorAlert.style.display = 'none';
                            }
                        }, 2000);
                    </script>
                        @endif
                        @if (session('success'))
                            <div id="successAlert" style="color: green; padding: 10px; margin-bottom: 20px; background-color: #d4edda; border: 1px solid #c3e6cb; border-radius: 4px;">
                                <strong>Success!</strong> {{ session('success') }}
                            </div>
                            <script>
                                setTimeout(function() {
                                    var successAlert = document.getElementById('successAlert');
                                    if (successAlert) {
                                        successAlert.style.display = 'none';
                                    }
                                }, 2000);
                            </script>
                        @endif
                        <form action="{{ route('users.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        <input type="hidden" name="id" value="{{ $user->id }}">
                         <div class="grid grid-cols-12 sm:gap-6">
                            
                            <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                <label for="input-label" class="form-label !font-normal">Name:</label>
                                <input type="text" class="form-control " id="input" placeholder="Enter Name" name="name" value="{{ $user->name }}">
                            </div>
                            <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                <label for="input-label" class="form-label !mb-2">Email:</label>
                                <input type="text" class="form-control " id="input-label" placeholder="Enter your email" name="email" value="{{ $user->email }}">
                            </div>
                            <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                <label for="input-placeholder" class="form-label">Password:</label>
                                <input type="password" class="form-control  placeholder:text-textmuted"
                                    id="input-placeholder" placeholder="Enter Password" name="password" value="{{ $user->password }}">
                            </div>
                            <div class="xl:col-span-4 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                <label for="input-date" class="form-label">Birthdate</label>
                                <input type="date" class="form-control " id="input-date" name="birthdate" value="{{ $user->birthdate }}">
                            </div>
                            <div class="xl:col-span-6 lf:col-span-6 md:col-span-6 sm:col-span-12 col-span-12">
                                <label for="photo" class="form-label">Photo</label>
                                <input type="file" class="form-control " id="photo" name="photo" accept="image/*">
                                <small class="form-text text-muted">Maximum file size is 2MB</small>
                                <div class="mt-3 flex items-start gap-4">
                                    <div>
                                        <p class="text-xs text-textmuted mb-2">Current photo</p>
                                        <img src="{{ $user->photo ? asset('storage/' . $user->photo) : asset('backend/assets/images/faces/13.jpg') }}" alt="Current photo" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #d1d5db;">
                                    </div>
                                    <div id="newPhotoPreviewWrapper" style="display: none;">
                                        <p class="text-xs text-textmuted mb-2">New photo</p>
                                        <img id="newPhotoPreviewImage" src="" alt="New photo preview" style="width: 80px; height: 80px; object-fit: cover; border-radius: 6px; border: 1px solid #d1d5db;">
                                    </div>
                                </div>
                            </div>
                            <div class="col-span-12">
                                <button class="ti-btn ti-btn-primary-full" type="submit">Update User</button>
                            </div>
                        </div>
                        </form>
                        <script>
                            document.addEventListener('DOMContentLoaded', function() {
                                var photoInput = document.getElementById('photo');
                                var newPreviewWrapper = document.getElementById('newPhotoPreviewWrapper');
                                var newPreviewImage = document.getElementById('newPhotoPreviewImage');

                                if (photoInput && newPreviewWrapper && newPreviewImage) {
                                    photoInput.addEventListener('change', function(event) {
                                        var file = event.target.files && event.target.files[0];
                                        if (!file) {
                                            newPreviewImage.src = '';
                                            newPreviewWrapper.style.display = 'none';
                                            return;
                                        }

                                        var reader = new FileReader();
                                        reader.onload = function(e) {
                                            newPreviewImage.src = e.target.result;
                                            newPreviewWrapper.style.display = 'block';
                                        };
                                        reader.readAsDataURL(file);
                                    });
                                }
                            });
                        </script>
                

                    </div>
                    
                    
                </div>
            </div>


    </div>
@endsection