# LBX Comex

[← Voltar ao portfólio](../README.md)

## O contexto

O projeto atende uma operação de comércio exterior com duas necessidades diferentes: apresentar os serviços da empresa ao público e oferecer à equipe uma ferramenta para acompanhar contratos, cotações, documentos e resultados.

## Projeto online

O site institucional está em produção em [lbxcomex.com.br](https://lbxcomex.com.br). Também é possível [conhecer a entrada do sistema administrativo](https://sistema.lbxcomex.com.br); contratos, documentos e dados da operação permanecem protegidos por autenticação.

## O que foi construído

- Site institucional com formulários de contato e solicitação de cotação.
- Sistema administrativo para contratos e cadastros operacionais.
- Emissão, visualização e validação de certificados e relatórios.
- Acompanhamento financeiro e indicadores de operação.
- Linha do tempo de contratos e consultas integradas.
- Controle de acesso e recuperação de conta.

## Decisões técnicas

O projeto é organizado em duas aplicações Laravel independentes: `site` e `sistema`. Essa separação reduz o acoplamento entre a presença institucional e a operação interna, permitindo evoluir e publicar cada parte conforme sua necessidade.

```mermaid
flowchart TD
    V[Visitante] --> SITE[Site institucional]
    SITE --> C[Contato e cotação]
    E[Equipe] --> SIS[Sistema administrativo]
    SIS --> O[Contratos e operação]
    SIS --> D[Relatórios e certificados]
    SIS --> F[Financeiro]
```

## Desafio marcante

Relatórios e certificados precisam manter consistência visual, rastreabilidade e regras específicas para diferentes operações. Estruturar helpers e serviços reutilizáveis permitiu reduzir duplicação e manter as emissões mais previsíveis.

## Aprendizados

O projeto aprofundou meu trabalho com geração de documentos, organização de fluxos administrativos e separação entre aplicações públicas e internas.

## Tecnologias

`PHP 8.2` · `Laravel 12` · `Blade` · `JavaScript` · `Vite` · `SQL`

> Código completo disponível apenas para apresentação técnica controlada.
