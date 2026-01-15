<?php

namespace App\Jobs;

use App\Events\EmailAddressWasChanged;
use App\Http\Requests\UpdateProfileRequest;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Storage;

final class UpdateProfile
{
    private array $attributes;

    public function __construct(
        private User $user,
        array $attributes = [],
        private ?UploadedFile $heroImage = null
    ) {
        $this->attributes = Arr::only($attributes, [
            'name',
            'email',
            'username',
            'github_username',
            'bio',
            'twitter',
            'bluesky',
            'website',
            'remove_hero_image',
        ]);
    }

    public static function fromRequest(User $user, UpdateProfileRequest $request): self
    {
        return new self($user, [
            'name' => $request->name(),
            'email' => $request->email(),
            'username' => strtolower($request->username()),
            'bio' => trim(strip_tags($request->bio())),
            'twitter' => $request->twitter(),
            'bluesky' => $request->bluesky(),
            'website' => $request->website(),
            'remove_hero_image' => $request->removeHeroImage(),
        ], $request->heroImage());
    }

    public function handle(): void
    {
        if ($this->heroImage) {
            $path = $this->heroImage->store('hero_images');

            if ($this->user->hero_image_path && Storage::exists($this->user->hero_image_path)) {
                Storage::delete($this->user->hero_image_path);
            }

            $this->attributes['hero_image_path'] = $path;
        }

        if ($this->attributes['remove_hero_image']) {
            $this->attributes['hero_image_path'] = null;

            if ($this->user->hero_image_path && Storage::exists($this->user->hero_image_path)) {
                Storage::delete($this->user->hero_image_path);
            }
        }

        $emailAddress = $this->user->emailAddress();

        $this->user->update($this->attributes);

        if ($emailAddress !== $this->user->emailAddress()) {
            $this->user->email_verified_at = null;
            $this->user->save();

            event(new EmailAddressWasChanged($this->user));
        }
    }
}
