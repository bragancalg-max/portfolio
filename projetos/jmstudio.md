# JM Studio

[← Voltar ao portfólio](../README.md)

## O contexto

Agendar um serviço parece simples, mas envolve disponibilidade, cadastro, confirmação, pagamento, atendimento e relacionamento posterior. O JM Studio reúne essa jornada em uma aplicação voltada tanto para clientes quanto para a administração.

## Projeto online

A experiência pública do estúdio está no ar em [sbjulianamartins.com.br](https://sbjulianamartins.com.br). A [agenda online](https://agenda.sbjulianamartins.com.br) mostra a jornada de agendamento, enquanto clientes e gestão interna seguem protegidos por autenticação.

## O que foi construído

- Consulta de disponibilidade e agendamento online.
- Cadastro e autenticação de clientes.
- Painel para acompanhamento de horários.
- Gestão administrativa de agenda e atendimentos.
- Programa de fidelidade com pontos e recompensas.
- Recibos e relatórios mensais em PDF.
- Integração com WhatsApp para comunicação automatizada.

## Decisões técnicas

O sistema utiliza Laravel como núcleo da aplicação e também disponibiliza endpoints para os fluxos do cliente e da agenda. Serviços específicos cuidam de recibos, relatórios e mensageria, mantendo essas responsabilidades fora dos controllers.

```mermaid
flowchart LR
    C[Cliente] --> AG[Agendamento]
    AG --> AV[Disponibilidade]
    AG --> AT[Atendimento]
    AT --> R[Recibo]
    AT --> F[Fidelidade]
    S[Sistema] --> W[Mensageria]
```

## Desafio marcante

O desafio foi manter a jornada simples para o cliente sem perder os controles necessários para a equipe. Regras de disponibilidade, confirmação e fidelidade foram separadas para que mudanças em uma etapa não quebrassem as demais.

## Aprendizados

O projeto trouxe uma visão mais completa sobre experiência de serviço: o sistema não termina quando o horário é criado. Confirmação, atendimento, recibo e retorno do cliente também fazem parte do produto.

## Tecnologias

`PHP 8.2` · `Laravel 12` · `Blade` · `JavaScript` · `APIs HTTP` · `PDF` · `SQL`

> Código completo disponível apenas para apresentação técnica controlada.
