<?php

namespace HexaPackageSmokeTests\LaravelHexaPackageGoogleDocs;

use hexa_core\Models\Setting;
use hexa_core\Security\Http\OutboundHttpRequest;
use hexa_core\Security\Http\OutboundHttpResponse;
use hexa_core\Security\Http\OutboundUrlGuard;
use hexa_core\Security\Http\SafeOutboundHttpClient;
use hexa_package_google_docs\Services\GoogleDocsWriteService;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use ReflectionMethod;
use Tests\TestCase;

/** A new document is shared with the address saved on the settings page, and with nobody when none is saved. */
final class NewDocumentSharingTest extends TestCase
{
    /** @var list<OutboundHttpRequest> What would have been sent to Google Drive. */
    private array $sent = [];

    /** Prepares an empty settings table and a stand-in for Google Drive. */
    protected function setUp(): void
    {
        parent::setUp();
        if (! Schema::hasTable('settings')) {
            Schema::create('settings', function (Blueprint $table): void {
                $table->id();
                $table->string('key')->unique();
                $table->text('value')->nullable();
                $table->string('group')->default('general');
                $table->string('type')->nullable();
                $table->string('label')->nullable();
                $table->integer('sort_order')->default(0);
                $table->timestamps();
            });
        }
        Setting::flushRuntimeCache();
        $this->app->instance(SafeOutboundHttpClient::class, new SafeOutboundHttpClient(
            new OutboundUrlGuard(static fn (): array => ['93.184.216.34']),
            function (OutboundHttpRequest $request): OutboundHttpResponse {
                $this->sent[] = $request;

                return new OutboundHttpResponse(200, ['Content-Type' => 'application/json'], '{"id":"stand-in"}');
            },
        ));
    }

    /** The saved address gets writing access, without a message from Google. */
    public function test_the_saved_address_gets_writing_access(): void
    {
        Setting::setValue('google_docs_owner_email', 'owner@example.test', 'packages');

        $this->assertTrue($this->share());

        $this->assertCount(1, $this->sent);
        $this->assertSame('/drive/v3/files/stand-in-document/permissions', parse_url($this->sent[0]->target->url, PHP_URL_PATH));
        $this->assertStringContainsString('sendNotificationEmail=false', $this->sent[0]->target->url);
        $this->assertSame(['role' => 'writer', 'type' => 'user', 'emailAddress' => 'owner@example.test'], json_decode((string) $this->sent[0]->body, true, flags: JSON_THROW_ON_ERROR));
    }

    /** The package brings no address of its own. */
    public function test_nobody_is_added_when_no_address_is_saved(): void
    {
        $this->assertFalse($this->share());
        $this->assertSame([], $this->sent);
    }

    /** Runs the sharing step of a new document. */
    private function share(): bool
    {
        $writer = $this->app->make(GoogleDocsWriteService::class)->forAccount('legacy');

        return (bool) (new ReflectionMethod($writer, 'ensureOwnerAccess'))->invoke($writer, 'stand-in-document', 'stand-in-token', '', '');
    }
}
