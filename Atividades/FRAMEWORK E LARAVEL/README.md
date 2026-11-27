### Questões Teóricas de Fixação

1. **Evolução Arquitetural:** O MVC artesanal ajudou a entender a separação entre Model, View e Controller, facilitando a compreensão de como o Laravel organiza e gerencia as partes de uma aplicação.

2. **A Nova Arquitetura do Laravel 11:** O Laravel 11 simplificou a estrutura dos arquivos de configuração. O principal ponto de inicialização e configuração passou a ser o arquivo bootstrap/app.php.

3. **Padrão 12-Factor App:** Utilizar o arquivo .env ajuda a proteger informações sensíveis, como senhas e credenciais do banco, evitando que elas fiquem expostas diretamente no código-fonte.

4. **O Papel da APP_KEY:** Alterar a APP_KEY pode fazer com que dados criptografados anteriormente não possam mais ser acessados, como cookies e informações armazenadas de forma criptografada.

5. **Isolamento de Diretórios:** O servidor deve apontar para a pasta public/ porque ela contém os arquivos que podem ser acessados publicamente. Isso ajuda a proteger arquivos internos, como configurações e informações sensíveis.

6. **Artisan CLI:** O php arquivo.php executa um script PHP diretamente, enquanto o php artisan permite utilizar comandos e ferramentas próprias do Laravel para facilitar o desenvolvimento e a manutenção.

7. **O Arquivo .env.example:** Ele serve como modelo das configurações necessárias para executar o projeto, permitindo que outros desenvolvedores configurem seus ambientes sem receber as informações privadas do arquivo .env.

8. **Motor de Templates Blade:** A diretiva {{ $variavel }} exibe o conteúdo escapando caracteres HTML, ajudando a evitar ataques XSS. Já {!! $variavel !!} exibe o conteúdo sem esse tratamento, podendo permitir a execução de códigos maliciosos.

9. **Responsabilidade do Controller:** Um Controller deve ter métodos curtos para facilitar a organização, manutenção e leitura do código. Consultas e regras de negócio podem ser separadas para evitar que ele fique sobrecarregado.

10. **A Ferramenta Tinker:** O php artisan tinker permite executar comandos PHP dentro do Laravel, testar modelos, consultar configurações e verificar comportamentos sem precisar criar arquivos separados.