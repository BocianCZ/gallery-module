<?php

namespace Modules\Gallery\Http\Controllers\Admin;

use Modules\Core\Http\Controllers\Admin\AdminBaseController;
use Modules\Gallery\Entities\Gallery;
use Modules\Gallery\Http\Requests\CreateGalleryRequest;
use Modules\Gallery\Http\Requests\UpdateGalleryRequest;
use Modules\Gallery\Repositories\GalleryRepository;
use Modules\Media\Repositories\FolderRepository;

class GalleryController extends AdminBaseController
{
    /** @var GalleryRepository */
    private $galleryRepository;

    /** @var FolderRepository */
    private $folderRepository;

    public function __construct(GalleryRepository $galleryRepository, FolderRepository $folderRepository)
    {
        parent::__construct();

        $this->galleryRepository = $galleryRepository;
        $this->folderRepository = $folderRepository;
    }

    public function index()
    {
        return view('gallery::admin.galleries.index')
            ->with([
                'galleries' => $this->galleryRepository->all()
            ]);
    }

    public function create()
    {
        return view('gallery::admin.galleries.create')
            ->with([
                'folders' => $this->folderOptions(),
            ]);
    }

    public function store(CreateGalleryRequest $request)
    {
        $this->galleryRepository->create($request->all());

        return redirect()->route('admin.gallery.galleries.index')
            ->withSuccess(
                trans('core::core.messages.resource created', ['name' => trans('gallery::galleries.gallery')])
            );
    }

    public function edit(Gallery $gallery)
    {
        return view('gallery::admin.galleries.edit')
            ->with([
                'gallery' => $gallery,
                'folders' => $this->folderOptions(),
            ]);
    }

    public function update(Gallery $gallery, UpdateGalleryRequest $request)
    {
        $this->galleryRepository->update($gallery, $request->all());

        return redirect()->route('admin.gallery.galleries.index')
            ->withSuccess(
                trans('core::core.messages.resource updated', ['name' => trans('gallery::galleries.gallery')])
            );
    }

    public function destroy(Gallery $gallery)
    {
        $this->galleryRepository->destroy($gallery);

        return redirect()->route('admin.gallery.galleries.index')
            ->withSuccess(
                trans('core::core.messages.resource deleted', ['name' => trans('gallery::galleries.gallery')])
            );
    }

    /**
     * Media folders for the gallery's folder select: id => path below the media root, sorted by path
     */
    private function folderOptions(): array
    {
        $root = rtrim(config('asgard.media.config.files-path'), '/') . '/';

        return $this->folderRepository->all()
            ->mapWithKeys(function ($folder) use ($root) {
                $path = $folder->path->getRelativeUrl();

                return [$folder->id => str_starts_with($path, $root) ? substr($path, strlen($root)) : $path];
            })
            ->sort(SORT_NATURAL | SORT_FLAG_CASE)
            ->all();
    }
}
