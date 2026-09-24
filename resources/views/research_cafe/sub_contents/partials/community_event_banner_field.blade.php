@php
    $bannerFieldKey = $bannerFieldKey ?? 'create';
    $existingBannerUrl = $existingBannerUrl ?? '';
    $zoneId = 'community-event-banner-zone-' . $bannerFieldKey;
    $inputId = 'community-event-banner-input-' . $bannerFieldKey;
    $placeholderId = 'community-event-banner-placeholder-' . $bannerFieldKey;
    $previewId = 'community-event-banner-preview-' . $bannerFieldKey;
    $removeBtnId = 'community-event-banner-remove-' . $bannerFieldKey;
    $removeBannerInputId = 'community-event-remove-banner-' . $bannerFieldKey;
    $oldBannerInputId = 'community-event-old-banner-' . $bannerFieldKey;
    $hasExisting = filled($existingBannerUrl);
@endphp

<style>
    .community-event-banner-field .upload-zone {
        border: 2px dashed var(--border);
        border-radius: var(--radius-sm);
        background: var(--surface-alt);
        padding: 24px;
        text-align: center;
        cursor: pointer;
        transition: border-color 0.2s, background 0.2s;
        position: relative;
        min-height: 140px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        overflow: hidden;
    }
    .community-event-banner-field .upload-zone:hover {
        border-color: var(--primary);
        background: var(--primary-soft);
    }
    .community-event-banner-field [data-banner-input] {
        position: absolute;
        inset: 0;
        opacity: 0;
        cursor: pointer;
        z-index: 3;
        width: 100%;
        height: 100%;
        margin: 0;
        padding: 0;
        border: 0;
        font-size: 0;
    }
    .community-event-banner-field [data-banner-placeholder],
    .community-event-banner-field [data-banner-preview] {
        pointer-events: none;
        position: relative;
        z-index: 1;
    }
    .community-event-banner-field .upload-zone .fi-rr-picture {
        font-size: 26px;
        color: var(--primary);
        margin: 0 auto;
        width: fit-content;
    }
    .community-event-banner-field .upload-title {
        font-size: 14px;
        font-weight: 700;
        color: var(--navy);
        margin-top: 6px;
    }
    .community-event-banner-field .upload-sub {
        font-size: 12.5px;
        color: var(--text-muted);
        margin-top: 3px;
        font-weight: 500;
    }
    .community-event-banner-field .upload-preview {
        width: 100%;
        height: 100%;
        object-fit: cover;
        border-radius: var(--radius-sm);
        position: absolute;
        inset: 0;
        z-index: 2;
    }
    .community-event-banner-field .banner-remove-btn {
        position: absolute;
        top: 10px;
        right: 10px;
        background: #c0392b;
        color: #fff;
        border: none;
        border-radius: 50%;
        width: 30px;
        height: 30px;
        font-size: 16px;
        cursor: pointer;
        display: none;
        z-index: 5;
        line-height: 1;
    }
    .community-event-banner-field .banner-remove-btn:hover {
        background: #962d22;
    }
</style>

<div class="col-md-6 form-group mb-3 community-event-banner-field d-flex flex-column">
    <label class="form-label" for="{{ $inputId }}">Event Banner</label>
    @if($bannerFieldKey === 'edit')
        <input type="hidden" name="old_banner" id="{{ $oldBannerInputId }}" value="{{ $existingBannerUrl }}" data-banner-old-url>
        <input type="hidden" name="remove_banner" id="{{ $removeBannerInputId }}" value="0" data-banner-remove-flag>
    @endif
    <div class="upload-zone flex-grow-1" id="{{ $zoneId }}" data-banner-zone>
        <div id="{{ $placeholderId }}" class="d-flex flex-column align-items-center" data-banner-placeholder @if($hasExisting) style="display:none;" @endif>
            <i class="fi fi-rr-picture d-flex"></i>
            <div class="upload-title">Upload Banner Image</div>
            <div class="upload-sub">PNG, JPG · Min 1200×630</div>
        </div>
        <img id="{{ $previewId }}"
            class="upload-preview"
            data-banner-preview
            @if($hasExisting) src="{{ $existingBannerUrl }}" data-has-existing="1" style="display:block;" @else style="display:none;" @endif
            alt="Event banner preview">
        <input type="file" name="banner" id="{{ $inputId }}" accept="image/*" data-banner-input>
        <button type="button" class="banner-remove-btn" id="{{ $removeBtnId }}" data-banner-remove-btn @if($hasExisting) style="display:block;" @endif>✕</button>
    </div>
</div>
