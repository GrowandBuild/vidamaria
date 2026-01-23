<?php

// Diagnóstico completo para problemas de logo no servidor Hostinger

echo "=== DIAGNÓSTICO DE LOGO - SERVIDOR HOSTINGER ===\n\n";

// 1. Verificar se o arquivo logo.svg existe
echo "1. Verificando arquivo logo.svg em public/:\n";
if (file_exists(public_path('logo.svg'))) {
    echo "✅ logo.svg existe em public/\n";
    echo "📁 Caminho: " . public_path('logo.svg') . "\n";
    echo "📏 Tamanho: " . filesize(public_path('logo.svg')) . " bytes\n";
    echo "🔐 Permissões: " . substr(sprintf('%o', fileperms(public_path('logo.svg'))), -4) . "\n";
} else {
    echo "❌ logo.svg NÃO existe em public/\n";
}

echo "\n";

// 2. Verificar link simbólico storage
echo "2. Verificando link simbólico storage:\n";
if (is_link(public_path('storage'))) {
    echo "✅ Link simbólico storage existe\n";
    echo "🔗 Destino: " . readlink(public_path('storage')) . "\n";
} else {
    echo "❌ Link simbólico storage NÃO existe\n";
}

echo "\n";

// 3. Verificar se o storage/app/public existe
echo "3. Verificando storage/app/public:\n";
if (is_dir(storage_path('app/public'))) {
    echo "✅ storage/app/public existe\n";
    echo "📁 Caminho: " . storage_path('app/public') . "\n";
    echo "🔐 Permissões: " . substr(sprintf('%o', fileperms(storage_path('app/public'))), -4) . "\n";
} else {
    echo "❌ storage/app/public NÃO existe\n";
}

echo "\n";

// 4. Verificar configuração de logo no banco
echo "4. Verificando configuração de logo no banco:\n";
try {
    $logoSetting = \App\Models\Setting::get('site.logo');
    if ($logoSetting) {
        echo "✅ Logo configurado no banco: " . $logoSetting . "\n";
        echo "📁 Caminho completo: storage/app/public/" . $logoSetting . "\n";
        
        // Verificar se o arquivo existe
        $logoPath = storage_path('app/public/' . $logoSetting);
        if (file_exists($logoPath)) {
            echo "✅ Arquivo de logo existe no storage\n";
            echo "📏 Tamanho: " . filesize($logoPath) . " bytes\n";
        } else {
            echo "❌ Arquivo de logo NÃO existe no storage\n";
        }
    } else {
        echo "ℹ️ Nenhum logo configurado no banco (usará logo.svg)\n";
    }
} catch (\Exception $e) {
    echo "❌ Erro ao verificar configuração: " . $e->getMessage() . "\n";
}

echo "\n";

// 5. Verificar URLs geradas
echo "5. Verificando URLs geradas:\n";
try {
    $logoSetting = \App\Models\Setting::get('site.logo');
    if ($logoSetting) {
        $logoUrl = asset('storage/' . $logoSetting);
        echo "🔗 URL do logo configurado: " . $logoUrl . "\n";
    } else {
        $logoUrl = asset('logo.svg');
        echo "🔗 URL do logo padrão: " . $logoUrl . "\n";
    }
} catch (\Exception $e) {
    echo "❌ Erro ao gerar URL: " . $e->getMessage() . "\n";
}

echo "\n";

// 6. Verificar variáveis de ambiente importantes
echo "6. Verificando variáveis de ambiente:\n";
echo "🌐 APP_URL: " . env('APP_URL') . "\n";
echo "📁 ASSET_URL: " . env('ASSET_URL', 'Não configurado') . "\n";
echo "🔗 FILESYSTEM_DRIVER: " . env('FILESYSTEM_DRIVER', 'local') . "\n";

echo "\n=== FIM DO DIAGNÓSTICO ===\n";
