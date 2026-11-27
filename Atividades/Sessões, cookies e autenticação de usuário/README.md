# Exercícios Semana 10 — Sessões, Cookies e Autenticação

## Parte A: Exercícios Teóricos de Fixação

1. **Protocolo Stateless:** Significa que o HTTP não guarda informações das requisições anteriores. Por isso, cookies e sessões são utilizados para manter os dados do usuário enquanto ele navega pelo site.

2. **Cookies vs. Sessões:** Os cookies armazenam informações no navegador do usuário, enquanto as sessões guardam os dados no servidor. As sessões são mais seguras para informações confidenciais, pois os dados não ficam diretamente armazenados no navegador.

3. **A Flag HttpOnly:** Essa configuração impede que códigos JavaScript acessem os cookies pelo navegador. Assim, mesmo que exista uma falha XSS, fica mais difícil para um invasor roubar o cookie de sessão do usuário.

4. **A Flag SameSite:** O atributo SameSite=Lax ajuda a impedir ataques CSRF, evitando que cookies sejam enviados em determinadas requisições feitas por outros sites.

5. **Ataque de Fixação de Sessão:** É um ataque em que o invasor tenta fazer a vítima utilizar um ID de sessão conhecido por ele. A função `session_regenerate_id(true)` cria um novo ID após o login e apaga o antigo, dificultando esse tipo de ataque.

6. **MD5 e Rainbow Tables:** MD5 e SHA256 são algoritmos rápidos, facilitando que invasores testem muitas senhas em pouco tempo. As Rainbow Tables são tabelas com hashes já calculados que podem ser usadas para descobrir senhas correspondentes.

7. **O Papel do Salt:** Salt é um valor aleatório adicionado à senha antes da criação do hash. Ele faz com que senhas iguais gerem hashes diferentes, dificultando ataques com tabelas prontas.

8. **Argon2id vs Bcrypt:** O Argon2id oferece maior proteção porque utiliza bastante memória durante o processamento. Isso dificulta ataques realizados com placas de vídeo (GPUs) e equipamentos especializados.

9. **Timing Attacks:** A função `password_verify()` é mais segura porque verifica a senha utilizando o hash armazenado e possui uma comparação preparada para evitar diferenças de tempo que poderiam ajudar um invasor. O operador `===` apenas compara os valores diretamente e não é indicado para verificar senhas.