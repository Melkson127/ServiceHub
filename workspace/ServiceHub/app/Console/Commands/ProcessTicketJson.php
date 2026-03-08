<?php

namespace App\Console\Commands;

use App\Models\TicketDetail;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class ProcessTicketJson extends Command
{
    protected $signature = 'tickets:process-json';
    protected $description = 'Processa arquivos JSON anexados aos tickets e preenche os campos do detalhe';

    public function handle()
    {
        $details = TicketDetail::where('need_process', '=', true)
            ->get();

        foreach ($details as $detail) {
            $path = $detail->attachments;
            if (!$path || !Storage::disk('public')->exists($path)) {
                continue;
            }
            $json = json_decode(Storage::disk('public')->get($path), true);
            if (!$json || !is_array($json)) {
                continue;
            }
            $update = [];
            if (empty($detail->description) && !empty($json['description'])) {
                $update['description'] = $json['description'];
            }
            if (empty($detail->environment) && !empty($json['environment'])) {
                $update['environment'] = $json['environment'];
            }
            if (empty($detail->system_version) && !empty($json['system_version'])) {
                $update['system_version'] = $json['system_version'];
            }
            $update['need_process'] = false;
            if ($update) {
                $detail->update($update);
            }
        }
        $this->info('Processamento de arquivos JSON de tickets concluído.');
    }
}
