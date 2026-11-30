=== MSSERVER — Site novo ===
Requires at least: 6.5
Requires PHP: 8.0
Stable tag: 1.0.0

Publica o site novo da MSSERVER dentro deste WordPress, com prévia antes de publicar e retorno ao
site original em um clique.

== Como usar ==

1. Plugins > Adicionar novo > Enviar plugin: envie msserver-site-novo.zip e ative. Nada muda para
   os visitantes: o site original continua no ar.
2. Menu "Site novo" > "Ver prévia do site novo": o site novo abre neste navegador, com uma faixa de
   prévia no canto. Para a equipe, copie o "Link de prévia".
3. Confira as páginas. Quando estiver pronto: "Publicar site novo".
4. Para desfazer: "Voltar ao site original" (na hora).

Emergência (se o painel não abrir): desative o plugin, renomeie a pasta do plugin pelo FTP ou
acrescente ao wp-config.php: define( 'MSSERVER_SITE_NOVO_DESLIGADO', true );

O pacote tem cerca de 75 MB (as imagens do site em vários tamanhos). Se o WordPress recusar o envio
pelo tamanho, descompacte o zip e envie a pasta msserver-site-novo para wp-content/plugins/ pelo FTP
ou pelo gerenciador de arquivos da hospedagem; depois ative em Plugins.

O plugin precisa ficar na pasta wp-content/plugins/msserver-site-novo (o painel confere) e o
WordPress, na raiz do domínio.
