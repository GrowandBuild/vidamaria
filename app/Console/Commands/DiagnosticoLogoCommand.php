<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DiagnosticoLogoCommand extends Command
{
    protected $signature = 'diagnostico:logo';
    protected $description = 'Diagnóstico completo para problemas de logo';

    public function handle()
    {
        $this->info("=== DIAGNÓSTICO DE LOGO - SERVIDOR HOSTINGER ===\n");

        // 1. Verificar se o arquivo logo.svg existe
        $this->info("1. Verificando arquivo logo.svg em public/:");
        if (file_exists(public_path('logo.svg'))) {
            $this->info("✅ logo.svg existe em public/");
            $this->info("📁 Caminho: " . public_path('logo.svg'));
            $this->info("📏 Tamanho: " . filesize(public_path('logo.svg')) . " bytes");
            $this->info("🔐 Permissões: " . substr(sprintf('%o', fileperms(public_path('logo.svg'))), -4));
        } else {
            $this->error("❌ logo.svg NÃO existe em public/");
        }

        $this->newLine();

        // 2. Verificar link simbólico storage
        $this->info("2. Verificando link simbólico storage:");
        if (is_link(public_path('storage'))) {
            $this->info("✅ Link simbólico storage existe");
            $this->info("🔗 Destino: " . readlink(public_path('storage')));
        } else {
            $this->error("❌ Link simbólico storage NÃO existe");
        }

        $this->newLine();

        // 3. Verificar se o storage/app/public existe
        $this->info("3. Verificando storage/app/public:");
        if (is_dir(storage_path('app/public'))) {
            $this->info("✅ storage/app/public existe");
            $this->info("📁 Caminho: " . storage_path('app/public'));
            $this->info("🔐 Permissões: " . substr(sprintf('%o', fileperms(storage_path('app/public'))), -4));
        } else {
            $this->error("❌ storage/app/public NÃO existe");
        }

        $this->newLine();

        // 4. Verificar configuração de logo no banco
        $this->info("4. Verificando configuração de logo no banco:");
        try {
            $logoSetting = \App\Models\Setting::get('site.logo');
            if ($logoSetting) {
                $this->info("✅ Logo configurado no banco: " . $logoSetting);
                $this->info("📁 Caminho completo: storage/app/public/" . $logoSetting);
                
                // Verificar se o arquivo existe
                $logoPath = storage_path('app/public/' . $logoSetting);
                if (file_exists($logoPath)) {
                    $this->info("✅ Arquivo de logo existe no storage");
                    $this->info("📏 Tamanho: " . filesize($logoPath) . " bytes");
                } else {
                    $this->error("❌ Arquivo de logo NÃO existe no storage");
                }
            } else {
                $this->info("ℹ️ Nenhum logo configurado no banco (usará logo.svg)");
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao verificar configuração: " . $e->getMessage());
        }

        $this->newLine();

        // 5. Verificar URLs geradas
        $this->info("5. Verificando URLs geradas:");
        try {
            $logoSetting = \App\Models\Setting::get('site.logo');
            if ($logoSetting) {
                $logoUrl = asset('storage/' . $logoSetting);
                $this->info("🔗 URL do logo configurado: " . $logoUrl);
            } else {
                $logoUrl = asset('logo.svg');
                $this->info("🔗 URL do logo padrão: " . $logoUrl);
            }
        } catch (\Exception $e) {
            $this->error("❌ Erro ao gerar URL: " . $e->getMessage());
        }

        $this->newLine();

        // 6. Verificar variáveis de ambiente importantes
        $this->info("6. Verificando variáveis de ambiente:");
        $this->info("🌐 APP_URL: " . env('APP_URL'));
        $this->info("📁 ASSET_URL: " . env('ASSET_URL', 'Não configurado'));
        $this->info("🔗 FILESYSTEM_DRIVER: " . env('FILESYSTEM_DRIVER', 'local'));

        $this->newLine();
        $this->info("=== FIM DO DIAGNÓSTICO ===");

        return 0;
    }
}
