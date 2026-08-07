# LuxOS / LuxAgro

[← Voltar ao portfólio](../README.md)

## O contexto

Operações de comércio exterior envolvem documentos, prazos, aprovações, cotações e diferentes perfis de usuário. Quando essas informações ficam espalhadas, acompanhar um processo se torna demorado e sujeito a falhas.

O LuxOS nasceu para reunir essa rotina em um único ambiente. A ideia não era somente digitalizar formulários, mas criar uma área de trabalho em que cada pessoa encontrasse rapidamente o que precisava.

## Projeto online

A presença pública da empresa pode ser acessada em [luxagro.com.br](https://luxagro.com.br). O [LuxOS está pronto e pode ser conhecido pela experiência inicial](https://sistema.luxagro.com.br), enquanto os módulos operacionais permanecem protegidos por autenticação.

## O que foi construído

- Gestão de processos e acompanhamento de etapas.
- Organização de documentos em uma experiência inspirada em gerenciadores de arquivos.
- Fluxos de aprovação, reprovação e emissão documental.
- Cotações, certificados, laudos, invoices e relatórios em PDF.
- Dashboard com indicadores operacionais e financeiros.
- Controle de acesso para administração, equipe e clientes.
- Aplicativo móvel integrado à API do sistema.

## Decisões técnicas

O backend utiliza Laravel, com regras distribuídas entre domínios e serviços para evitar controllers excessivamente grandes. A interface web combina Blade, JavaScript modular e CSS dedicado. O aplicativo móvel utiliza React Native, Expo e TypeScript.

```mermaid
flowchart LR
    U[Usuário web] --> W[Interface Blade e JavaScript]
    M[Aplicativo móvel] --> A[API Laravel]
    W --> A
    A --> S[Serviços e regras de domínio]
    S --> B[(Banco relacional)]
    S --> I[Integrações externas]
```

## Desafio marcante

Um dos maiores desafios foi equilibrar uma interface rica, parecida com um desktop, com a necessidade de manter os fluxos simples. A solução foi dividir a experiência em módulos menores, permitir acesso conforme o perfil e criar uma jornada própria para dispositivos móveis em vez de apenas reduzir a tela desktop.

## Aprendizados

Este projeto reforçou a importância de separar regra de negócio da apresentação, tratar geração de documentos como um domínio próprio e desenhar permissões desde o início. Também mostrou que uma boa interface operacional precisa reduzir decisões desnecessárias, não apenas parecer moderna.

## Tecnologias

`PHP` · `Laravel` · `Blade` · `JavaScript` · `Vite` · `React Native` · `Expo` · `TypeScript` · `SQL`

> Código completo disponível apenas para apresentação técnica controlada.
