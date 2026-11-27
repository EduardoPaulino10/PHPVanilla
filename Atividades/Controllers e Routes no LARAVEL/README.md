### Questões Teóricas de Fixação

1. **Semântica RESTful:** O método GET deve ser usado apenas para consultar informações. Se fosse usado para excluir dados, robôs de busca poderiam acessar o endereço e acabar apagando informações sem querer.

2. **Idempotência:** Significa que repetir uma requisição várias vezes produz o mesmo resultado final. O PUT é idempotente porque atualiza um recurso para um estado definido. Já o POST pode criar vários registros quando é enviado mais de uma vez.

3. **Resource Controllers:** As sete ações são:
   - index: lista os registros.
   - create: mostra o formulário de cadastro.
   - store: salva um novo registro.
   - show: mostra um registro específico.
   - edit: mostra o formulário de edição.
   - update: atualiza um registro.
   - destroy: exclui um registro.

4. **Injeção de Dependências:** O Laravel utiliza o Service Container para criar e entregar automaticamente os objetos necessários ao método, como o Request, sem precisar usar new Request().

5. **Method Spoofing:** Os formulários HTML aceitam apenas GET e POST de forma nativa. O Laravel resolve isso utilizando @method(), que informa qual método HTTP deve ser utilizado, como PUT ou DELETE.

6. **Ataques CSRF:** É um ataque em que um site malicioso tenta realizar ações usando a sessão de um usuário sem sua autorização. A diretiva @csrf gera um token de segurança que o Laravel verifica antes de aceitar a requisição.

7. **Constraints de Rota:** Servem para limitar os formatos aceitos nos parâmetros das rotas. Por exemplo, whereNumber('id') aceita apenas números. Quando o formato não corresponde, o Laravel retorna erro 404.

8. **Rotas Nomeadas:** Facilitam a manutenção e evitam erros nos endereços. Se uma URL mudar, basta atualizar a rota, sem precisar alterar todos os links que utilizam seu nome.

9. **Single Responsibility no Controller:** Manter a validação simples ajuda a deixar o código organizado e fácil de entender. Assim, o controller não fica sobrecarregado com muitas responsabilidades.

10. **A Ferramenta route:list:** Mostra todas as rotas cadastradas no projeto, seus métodos HTTP, endereços e controllers responsáveis. Isso facilita a consulta e a organização dos endpoints.