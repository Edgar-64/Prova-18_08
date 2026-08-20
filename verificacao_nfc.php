<?php
session_start();
if (!isset($_SESSION['temp_usuario_id'])) {
    header("Location: index.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Leitura NFC no Celular</title>
</head>

<body>
    <h2>Autenticação 2FA por NFC</h2>
    <p>Aproxime a sua tag NFC do celular.</p>
    <button id="lerNfc">Escanear com o Celular</button>
    <p id="status" style="color: blue;"></p>

    <script>
        const btnLer = document.getElementById('lerNfc');
        const statusEl = document.getElementById('status');

        btnLer.addEventListener('click', async () => {
            // Verifica se o navegador suporta Web NFC
            if (!('NDEFReader' in window)) {
                statusEl.textContent = "O seu navegador não suporta leitura NFC. Use o Google Chrome no Android.";
                statusEl.style.color = "red";
                return;
            }

            try {
                statusEl.textContent = "Aproxime a tag NFC do aparelho...";

                const ndef = new NDEFReader();
                await ndef.scan();

                ndef.onreading = event => {
                    const decoder = new TextDecoder();
                    let nfcSerial = "";

                    // O número de série (UID) da tag vem no evento
                    if (event.serialNumber) {
                        nfcSerial = event.serialNumber;
                    } else {
                        // Alternativa caso pegue o registro interno
                        for (const record of event.message.records) {
                            if (record.recordType === "text") {
                                nfcSerial = decoder.decode(record.data);
                            }
                        }
                    }

                    statusEl.textContent = "Tag lida! Validando...";
                    enviarParaBackend(nfcSerial);
                };

            } catch (error) {
                console.error(error);
                statusEl.textContent = "Erro ao iniciar o NFC: " + error;
                statusEl.style.color = "red";
            }
        });

        async function enviarParaBackend(serial) {
            const response = await fetch('processar_nfc.php', {
                method: 'POST',
                headers: {'Content-Type': 'application/json'},
                body: JSON.stringify({nfc_hash: serial})
            });
            const data = await response.json();

            if (data.sucesso) {
                window.location.href = 'painel.php';
            } else {
                // Mostra o erro detalhado que veio do PHP
                statusEl.textContent = data.erro;
                statusEl.style.color = "red";
            }
        }
        ndef.onreading = event => {
            let nfcSerial = event.serialNumber;

            // Mostra o código direto na tela do seu celular para você copiar!
            statusEl.textContent = "Código lido: " + nfcSerial;

            enviarParaBackend(nfcSerial);
        };
    </script>
</body>

</html>