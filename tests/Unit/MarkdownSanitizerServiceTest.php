<?php

namespace Tests\Unit;

use App\Services\MarkdownSanitizerService;
use Tests\TestCase;

class MarkdownSanitizerServiceTest extends TestCase
{
    public function test_merender_markdown_terstruktur_dengan_aman(): void
    {
        $service = new MarkdownSanitizerService();

        $html = $service->toSafeHtml("## Judul\n- [ ] Belum\n- [x] Selesai\n> [!NOTE] Catatan penting");

        $this->assertStringContainsString('<h2>Judul</h2>', $html);
        $this->assertStringContainsString('Belum', $html);
        $this->assertStringContainsString('Selesai', $html);
        $this->assertStringContainsString('<blockquote>', $html);
    }

    public function test_membersihkan_script_event_handler_dan_javascript_url(): void
    {
        $service = new MarkdownSanitizerService();

        $dirty = "<script>alert(1)</script>\n<img src=x onerror=alert(2)>\n[Klik](javascript:alert(3))";
        $html = $service->toSafeHtml($dirty);

        $this->assertStringNotContainsString('<script>', $html);
        $this->assertStringNotContainsString('onerror=', $html);
        $this->assertStringNotContainsString('javascript:', $html);
    }
}
