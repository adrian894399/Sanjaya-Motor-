<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\WhatsappAdmin;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class WhatsappRedirectController extends Controller
{
    public function __invoke(Request $request, WhatsappAdmin $admin): RedirectResponse
    {
        abort_unless($admin->is_active, 404);

        $admin->increment('total_clicks');

        $phone = preg_replace('/[^0-9]/', '', $admin->phone) ?? '';
        $message = trim((string) $request->query(
            'message',
            'Halo Sanjaya Motor Bandung, saya ingin konsultasi mengenai stok motor bekas.'
        ));

        $url = 'https://wa.me/' . $phone . '?text=' . rawurlencode($message);

        return redirect()->away($url);
    }
}
