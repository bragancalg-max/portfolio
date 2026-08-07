# Decisões técnicas e amostras de código

[← Voltar ao portfólio](README.md)

Esta seção reúne padrões que aparecem com frequência nos projetos apresentados. Os exemplos foram isolados e generalizados para destacar decisões de engenharia, sem carregar dados, identidade visual ou regras comerciais dos sistemas originais.

## 1. Isolamento de dados por perfil

Em sistemas com administradores, equipe e clientes, esconder um botão na interface não é suficiente. A consulta ao banco também precisa respeitar o escopo de quem está autenticado.

[Ver `ApplyUserScope.php`](amostras/laravel/ApplyUserScope.php)

Pontos importantes:

- administradores mantêm acesso integral;
- outros perfis recebem filtros no próprio `Builder`;
- um identificador inexistente utiliza um conjunto vazio seguro;
- a regra fica centralizada e pode ser reutilizada em diferentes módulos.

## 2. Autorização como serviço pequeno

Quando vários controllers precisam localizar um recurso e validar acesso, encapsular esse fluxo evita diferenças de comportamento entre telas.

[Ver `ResolveAuthorizedResource.php`](amostras/laravel/ResolveAuthorizedResource.php)

O serviço possui uma responsabilidade clara: resolver o recurso solicitado e interromper a requisição com o status HTTP adequado quando ele não existe ou não está autorizado.

## 3. Documento pesado fora da requisição

Geração de PDFs pode envolver renderização HTML, navegador headless e armazenamento. Executar tudo durante uma requisição deixa a experiência lenta e aumenta o risco de timeout.

[Ver `GenerateDocumentJob.php`](amostras/laravel/GenerateDocumentJob.php)

O Job mantém apenas o identificador necessário na fila, recupera o estado atual no momento da execução e delega a geração a um serviço especializado. Isso também facilita tentativas automáticas e observabilidade.

## 4. Estado assíncrono no aplicativo móvel

Telas mobile precisam representar carregamento, sucesso e falha sem atualizar estado depois que o componente já foi desmontado.

[Ver `useAsyncResource.ts`](amostras/mobile/useAsyncResource.ts)

O hook oferece uma interface pequena, permite recarregamento explícito e mantém o tratamento de erro consistente entre diferentes telas.

O `loader` é recebido como dependência e deve ser memoizado pelo componente chamador quando utilizar valores externos. Assim, mudanças intencionais recarregam os dados sem criar ciclos de renderização.

## 5. Segurança verificada por comportamento

Regras de acesso importantes devem estar cobertas por testes que descrevem o comportamento esperado, não apenas detalhes internos da implementação.

[Ver `ResourceAccessTest.php`](amostras/tests/ResourceAccessTest.php)

O exemplo cobre acesso administrativo, isolamento entre contas e resposta para visitante não autenticado.

## Critérios que procuro manter

- Controllers coordenam a entrada HTTP; regras reutilizáveis ficam em serviços.
- Consultas já nascem com o escopo correto de acesso.
- Integrações externas ficam atrás de contratos ou serviços próprios.
- Processos lentos utilizam filas quando a resposta imediata não é necessária.
- Configuração e credenciais vêm do ambiente, nunca do código.
- Testes descrevem permissões e regras com impacto real para o usuário.

Esses exemplos são intencionalmente pequenos. Em produção, eles convivem com validação de entrada, logs estruturados, tratamento de falhas e métricas adequadas ao contexto de cada aplicação.
