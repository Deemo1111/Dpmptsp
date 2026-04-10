<?php

namespace App\Http\Controllers;

use App\Models\Page;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class PublicPageController extends Controller
{
    public function show(Page $page)
    {
        if ($page->status !== 'published' || ($page->published_at && $page->published_at->isFuture())) {
            throw new NotFoundHttpException();
        }

        return $this->renderPublic('public.pages.show', [
            'page' => $page,
        ]);
    }
}
