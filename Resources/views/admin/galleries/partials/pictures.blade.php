{{--
    Where the gallery's pictures come from: a Media folder (all its images, read when the gallery renders)
    or, with no folder chosen, the hand-picked photos. Hand-picked photos are kept while a folder is set.
--}}
<?php
    /** @var \Modules\Gallery\Entities\Gallery|null $gallery */
    $gallery = $gallery ?? null;
?>
<div class="form-group{{ $errors->has('folder_id') ? ' has-error' : '' }}">
    {!! Form::label('folder_id', trans('gallery::galleries.folder')) !!}
    {!! Form::select('folder_id', ['' => trans('gallery::galleries.no folder')] + $folders, old('folder_id', $gallery?->folder_id), ['class' => 'jsGalleryFolder']) !!}
    {!! $errors->first('folder_id', '<span class="help-block">:message</span>') !!}
    <p class="help-block">
        {{ trans('gallery::galleries.folder help') }}
        @if ($gallery?->usesFolder())
            <strong>{{ trans('gallery::galleries.folder image count', ['count' => $gallery->pictures()->count()]) }}</strong>
        @endif
    </p>
</div>
<div class="jsGalleryFolderOptions">
    {!! Form::normalCheckbox('include_subfolders', trans('gallery::galleries.include subfolders'), $errors, $gallery) !!}
</div>
<div class="jsGalleryFiles">
    @mediaMultiple('gallery', $gallery, null, trans('gallery::galleries.photos'))
</div>

@push('js-stack')
    <script type="text/javascript">
        $(document).ready(function () {
            var $folder = $('select.jsGalleryFolder');
            $folder.selectize({allowEmptyOption: true});

            function toggleGallerySource() {
                var hasFolder = !!$folder.val();
                $('.jsGalleryFolderOptions').toggle(hasFolder);
                $('.jsGalleryFiles').toggle(!hasFolder);
            }

            $folder.on('change', toggleGallerySource);
            toggleGallerySource();
        });
    </script>
@endpush
