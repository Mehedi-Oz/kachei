<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Support\AdminVerificationDemo;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

/**
 * Read-only verification queue.
 *
 * Demo wiring only: submissions come from {@see AdminVerificationDemo} and no
 * decision is persisted. Phase 2, plan 04 replaces this with
 * `vendor_profiles` / `vendor_documents` queries without changing the views.
 */
class VerificationQueueController extends Controller
{
    /**
     * Every submission waiting on a decision.
     */
    public function index(): View
    {
        return view('admin.verifications.index');
    }

    /**
     * One submission with its documents and the decision panel.
     */
    public function show(string $vendor): View
    {
        $submission = AdminVerificationDemo::find($vendor);

        if ($submission === null) {
            throw new NotFoundHttpException('That submission is not in the queue.');
        }

        return view('admin.verifications.show', [
            'adminVendor' => $submission,
        ]);
    }

    /**
     * One uploaded document at full size, with a way back to the submission.
     */
    public function document(string $vendor, string $document): View
    {
        $submission = AdminVerificationDemo::find($vendor);

        if ($submission === null) {
            throw new NotFoundHttpException('That submission is not in the queue.');
        }

        $file = collect($submission['documents'])->firstWhere('key', $document);

        if ($file === null) {
            throw new NotFoundHttpException('That document is not part of this submission.');
        }

        return view('admin.verifications.document', [
            'adminVendor' => $submission,
            'adminDocument' => $file,
        ]);
    }
}
