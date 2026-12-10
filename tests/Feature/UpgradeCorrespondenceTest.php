<?php

namespace Tests\Feature;

use App\Models\Document;
use App\Models\DocumentAttachment;
use App\Models\DocumentReceipt;
use App\Models\Reply;
use App\Models\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class UpgradeCorrespondenceTest extends TestCase
{
    use DatabaseTransactions;

    public function test_login_page_loads(): void
    {
        $this->get('/login')->assertOk();
    }

    public function test_admin_can_open_core_pages_and_existing_documents(): void
    {
        $admin = User::query()->where('role', 'admin')->where('status', 'active')->firstOrFail();

        $this->actingAs($admin)
            ->get('/')
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('documents.inbox'))
            ->assertOk();

        $this->actingAs($admin)
            ->get(route('documents.sent'))
            ->assertOk();

        $attachment = DocumentAttachment::query()
            ->whereNotNull('file_path')
            ->where('file_path', '!=', '')
            ->whereHas('document')
            ->firstOrFail();

        $this->assertTrue(
            Storage::disk('public')->exists($attachment->file_path),
            'Old attachment file missing from storage/app/public'
        );

        $viewer = $attachment->document->sender;
        if ($viewer && $viewer->status !== 'active') {
            $viewer->update(['status' => 'active']);
        }
        $viewer ??= $admin;

        $response = $this->actingAs($viewer)->get(route('documents.show', $attachment->document_id));
        $response->assertOk();
        $response->assertDontSee('public/storage/', false);
        $response->assertSee('storage/'.ltrim($attachment->file_path, '/'), false);

        $this->actingAs($viewer)
            ->get(route('attachment.download', $attachment))
            ->assertOk();
    }

    public function test_send_receive_and_reply_on_existing_database(): void
    {
        Storage::fake('public');

        $admin = User::query()->where('role', 'admin')->where('status', 'active')->firstOrFail();
        $employee = User::query()->where('role', 'employee')->firstOrFail();
        $employee->update(['status' => 'active']);

        $beforeDocuments = Document::query()->count();
        $file = UploadedFile::fake()->create('upgrade-test.pdf', 80, 'application/pdf');

        $store = $this->actingAs($admin)->post(route('documents.memo.store'), [
            'title' => 'اختبار ترقية Laravel 13',
            'content' => 'محتوى تجريبي بعد الترقية',
            'recipients' => [$employee->id],
            'attachments' => [$file],
        ]);

        $store->assertRedirect();

        $this->assertSame($beforeDocuments + 1, Document::query()->count());

        $document = Document::query()->latest('id')->firstOrFail();
        $this->assertSame('اختبار ترقية Laravel 13', $document->title);
        $this->assertTrue(DocumentReceipt::query()->where('document_id', $document->id)->where('user_id', $employee->id)->exists());

        $inbox = $this->actingAs($employee)->get(route('documents.inbox'));
        $inbox->assertOk();
        $inbox->assertSee('اختبار ترقية Laravel 13', false);

        $show = $this->actingAs($employee)->get(route('documents.show', $document));
        $show->assertOk();

        $reply = $this->actingAs($employee)->post(route('documents.reply', $document), [
            'content' => 'تم الاستلام بعد الترقية',
        ]);
        $reply->assertRedirect();

        $this->assertTrue(
            Reply::query()->where('document_id', $document->id)->where('content', 'تم الاستلام بعد الترقية')->exists()
        );

        $adminShow = $this->actingAs($admin)->get(route('documents.show', $document));
        $adminShow->assertOk();
        $adminShow->assertSee('تم الاستلام بعد الترقية', false);
    }
}
