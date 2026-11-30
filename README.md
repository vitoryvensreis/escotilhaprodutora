# Escotilha Produtora
Site institucional PHP, sem banco de dados, dependências ou credenciais. CSS e JS externos. Portfólio com seis vídeos do YouTube; o player carrega somente ao clicar. Miniaturas são externas. Títulos e disponibilidade de incorporação precisam ser confirmados. Links dos produtos e telefone devem ser revisados pelo responsável. Dados legais (CNPJ, endereço completo e canal LGPD) precisam de revisão antes da solicitação de verificação empresarial da Meta. Política de privacidade e termos são versões iniciais.

## Local
`php -S 127.0.0.1:8000 -t public`

## Deploy
GitHub Actions em main. Usa SSH com verificação estrita do host, usuário exclusivo do site e os seis secrets previamente cadastrados. Faz backup fora do diretório público, sincroniza somente public/ sem apagar arquivos anteriores e testa HTTPS. Não usa banco nem .env; caso necessário no futuro, manter .env fora do diretório público e do Git.
