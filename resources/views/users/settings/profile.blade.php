@title('Profile')

<section aria-labelledby="profile_settings_heading">
    <x-forms.form method="PUT" action="{{ route('settings.profile.update') }}">
        <div class="shadow-sm sm:rounded-md sm:overflow-hidden">
            <div class="bg-white py-6 px-4 space-y-6 sm:p-6">
                <div>
                    <h2 id="profile_settings_heading" class="text-lg leading-6 font-medium text-gray-900">
                        Profile
                    </h2>
                    <p class="mt-1 text-sm leading-5 text-gray-500">
                        Update your profile information.
                    </p>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12 sm:col-span-6 space-y-6">
                        <div>
                            <x-forms.label for="name" />

                            <x-forms.inputs.input name="name" :value="Auth::user()->name()" required />
                        </div>

                        <div>
                            <x-forms.label for="bio" />

                            <x-forms.inputs.textarea name="bio" maxlength="160">
                                {{ Auth::user()->bio() }}
                            </x-forms.inputs.textarea>

                            <span class="mt-2 text-sm text-gray-500">
                                The user bio is limited to 160 characters.
                            </span>
                        </div>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <p class="block text-sm leading-5 font-medium text-gray-700" aria-hidden="true">
                            Profile Image
                        </p>

                        <div class="flex items-center mt-2">
                            <div class="shrink-0 inline-block overflow-hidden" aria-hidden="true">
                                <div class="flex justify-center lg:justify-start">
                                    <x-avatar :user="Auth::user()" class="h-32 w-32 mt-4" unlinked :show-refresh="Auth::user()->isLoggedInUser()" />
                                </div>

                                <span class="mt-4 inline-block text-sm text-gray-500">
                                    Refresh your avatar for<br>

                                    <a href="https://github.com/{{ Auth::user()->githubUsername() }}"
                                        class="text-lio-700">
                                        your GitHub profile
                                    </a>.
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-12 gap-6">
                    <div class="col-span-12">
                        <p class="block text-sm leading-5 font-medium text-gray-700" aria-hidden="true">
                            Hero Image
                        </p>


                        <div class="mt-2" x-data="{
                            photoName: null,
                            photoPreview: '{{ Auth::user()->heroImage() }}',
                            removePhoto: false,
                            handleFileSelect(event) {
                                if (event.target.files.length) {
                                    const file = event.target.files[0];
                                    if (file.size > 2 * 1024 * 1024) {
                                        alert('The file size cannot exceed 2MB.');
                                        event.target.value = '';
                                        return;
                                    }
                                    this.photoName = file.name;
                                    this.removePhoto = false;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        this.photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL(file);
                                }
                            },
                            handleDrop(event) {
                                this.isDropping = false;
                                if (event.dataTransfer.files.length > 0) {
                                    const file = event.dataTransfer.files[0];
                                    if (file.size > 2 * 1024 * 1024) {
                                        alert('The file size cannot exceed 2MB.');
                                        return;
                                    }
                                    this.photoName = file.name;
                                    this.removePhoto = false;
                                    const reader = new FileReader();
                                    reader.onload = (e) => {
                                        this.photoPreview = e.target.result;
                                    };
                                    reader.readAsDataURL(file);
                                    // Update the file input manually
                                    const dataTransfer = new DataTransfer();
                                    dataTransfer.items.add(file);
                                    this.$refs.photo.files = dataTransfer.files;
                                }
                            },
                            removeImage() {
                                this.photoPreview = null;
                                this.photoName = null;
                                this.$refs.photo.value = null;
                                this.removePhoto = true;
                            }
                        }">
                            <input type="hidden" name="remove_hero_image" x-bind:value="removePhoto ? '1' : '0'">
                            <input type="file" class="hidden" name="hero_image" x-ref="photo"
                                x-on:change="handleFileSelect($event)" />

                            <div class="relative group mt-2 flex justify-center items-center h-48 border-2 border-dashed rounded-md cursor-pointer transition-all duration-200 overflow-hidden"
                                x-bind:class="{
                                    'border-gray-300 hover:border-lio-400': !isDropping,
                                    'border-lio-500 bg-lio-50': isDropping,
                                    'border-none': photoPreview
                                }"
                                x-on:click.prevent="$refs.photo.click()" x-on:dragover.prevent="isDropping = true"
                                x-on:dragleave.prevent="isDropping = false" x-on:drop.prevent="handleDrop($event)">

                                <template x-if="photoPreview">
                                    <div class="absolute inset-0 w-full h-full bg-cover bg-center transition-transform duration-500 group-hover:scale-105"
                                        x-bind:style="'background-image: url(\'' + photoPreview + '\');'">
                                    </div>
                                </template>

                                <!-- Remove image button-->
                                <button type="button" x-show="photoPreview"
                                    class="absolute top-3 right-3 z-10 p-2 bg-red-600 hover:bg-red-700 text-white rounded-full shadow-lg transition-all duration-200 hover:scale-110 focus:outline-none focus:ring-2 focus:ring-red-500 focus:ring-offset-2"
                                    x-on:click.stop="removeImage()" title="Remove image">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>

                                <!-- Always visible overlay when image exists -->
                                <div x-show="photoPreview"
                                    class="absolute inset-0 bg-gradient-to-t from-black/70 via-black/20 to-transparent flex flex-col items-center justify-end pb-4 transition-opacity duration-300">
                                    <svg class="h-8 w-8 mb-2 text-white drop-shadow-lg" fill="none"
                                        stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z" />
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15 13a3 3 0 11-6 0 3 3 0 016 0z" />
                                    </svg>
                                    <span class="text-sm font-medium text-white drop-shadow-lg">Click or drag to change
                                        hero image</span>
                                </div>

                                <div x-show="photoPreview"
                                    class="absolute inset-0 bg-black/40 opacity-0 group-hover:opacity-100 transition-opacity duration-300 flex items-center justify-center backdrop-blur-[2px] pointer-events-none">
                                </div>

                                <div x-show="!photoPreview" class="text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" stroke="currentColor" fill="none"
                                        viewBox="0 0 48 48">
                                        <path
                                            d="M28 8H12a4 4 0 00-4 4v20m32-12v8m0 0v8a4 4 0 01-4 4H12a4 4 0 01-4-4v-4m32-4l-3.172-3.172a4 4 0 00-5.656 0L28 28M8 32l9.172-9.172a4 4 0 015.656 0L28 28m0 0l4 4m4-24h8m-4-4v8m-12 4h.02"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round" />
                                    </svg>
                                    <p class="mt-1 text-sm text-gray-600">
                                        <span
                                            class="font-medium text-lio-600 hover:text-lio-500 transition duration-150 ease-in-out">
                                            Select Hero Image
                                        </span>
                                        <span class="text-gray-500"> or drag and drop</span>
                                    </p>
                                    <p class="mt-1 text-xs text-gray-500">
                                        PNG, JPG, GIF up to 2MB
                                    </p>
                                </div>

                                <div x-show="isDropping"
                                    class="absolute inset-0 bg-lio-500/20 flex items-center justify-center border-4 border-lio-500 rounded-md pointer-events-none backdrop-blur-sm">
                                    <span
                                        class="bg-lio-600 text-white px-4 py-2 rounded-full shadow-lg font-bold animate-bounce text-sm">Drop
                                        to upload!</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-span-12">
                        <x-forms.label for="email" />

                        <x-forms.inputs.email name="email" :value="Auth::user()->emailAddress()" required />

                        @unless (Auth::user()->hasVerifiedEmail())
                            <span class="mt-2 text-sm text-gray-500">
                                This email address is not verified yet.

                                <a href="{{ route('verification.notice') }}" class="text-lio-500">
                                    Resend verification email.
                                </a>
                            </span>
                        @endunless
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <x-forms.label for="username" />

                        <x-forms.inputs.input name="username" :value="Auth::user()->username()" required />
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <x-forms.label for="website" />

                        <x-forms.inputs.input name="website" :value="Auth::user()->website()" prefix-icon="heroicon-o-globe-alt" />
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <x-forms.label for="twitter">X (Twitter) handle</x-forms.label>

                        <x-forms.inputs.input name="twitter" :value="Auth::user()->twitter()" prefix-icon="heroicon-o-at-symbol"
                            class="nav-search" />

                        <span class="mt-2 text-sm text-gray-500">
                            Enter your X (Twitter) handle without the leading @ symbol
                        </span>
                    </div>

                    <div class="col-span-12 sm:col-span-6">
                        <x-forms.label for="bluesky">Bluesky handle</x-forms.label>

                        <x-forms.inputs.input name="bluesky" :value="Auth::user()->bluesky()" prefix-icon="heroicon-o-at-symbol"
                            class="nav-search" placeholder="johndoe.bsky.social" />

                        <span class="mt-2 text-sm text-gray-500">
                            Enter your Bluesky handle without the leading @ symbol
                        </span>
                    </div>
                </div>
            </div>

            <div class="px-4 py-3 bg-gray-50 text-right sm:px-6">
                <span class="inline-flex rounded-md shadow-xs">
                    <x-buttons.primary-button type="submit">
                        Update Profile
                    </x-buttons.primary-button>
                </span>
            </div>
        </div>
    </x-forms.form>
</section>
