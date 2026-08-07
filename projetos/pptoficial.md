# PPT Oficial

[← Voltar ao portfólio](../README.md)

## O contexto

Uma academia de artes marciais precisa comunicar sua identidade, apresentar modalidades e professores e, ao mesmo tempo, organizar alunos, graduações, documentos e finanças.

O projeto foi pensado como um ecossistema com uma parte pública e outra administrativa, mantendo a experiência de quem conhece a academia separada da rotina interna da equipe.

## Projeto online

O site público está disponível em [pptoficial.com.br](https://pptoficial.com.br). A [aplicação da equipe também pode ser conhecida pela tela inicial](https://sistema.pptoficial.com.br), enquanto cadastros, documentos e controles administrativos permanecem autenticados.

## O que foi construído

- Site com modalidades, planos, professores, formação e conquistas.
- Gestão de alunos, professores, mestres e academias.
- Organização de modalidades, graduações e linhagens.
- Emissão de carteirinhas, diplomas e certificados.
- Dashboard e acompanhamento financeiro.
- Área administrativa com autenticação e permissões.

## Decisões técnicas

A aplicação utiliza Laravel e Blade, com rotas e módulos administrativos separados por domínio. Os documentos são gerados a partir de dados estruturados, evitando a manutenção manual de carteirinhas e certificados.

```mermaid
flowchart LR
    P[Site público] --> M[Modalidades e professores]
    A[Painel administrativo] --> C[Cadastros]
    C --> AL[Alunos e graduações]
    C --> PR[Professores e linhagens]
    AL --> DOC[Carteirinhas e certificados]
```

## Desafio marcante

O principal desafio foi representar relações esportivas que não são apenas cadastrais, como modalidades, graduações e linhagens. A modelagem precisou permitir evolução sem transformar cada nova regra em uma exceção isolada.

## Aprendizados

Esse trabalho mostrou como um sistema pode preservar a identidade de uma organização e, ao mesmo tempo, tornar suas rotinas mais organizadas. Também trouxe experiência com documentos personalizados e relacionamentos de dados mais ricos.

## Tecnologias

`PHP 8.2` · `Laravel 12` · `Blade` · `JavaScript` · `Vite` · `SQL`

> Código completo disponível apenas para apresentação técnica controlada.
