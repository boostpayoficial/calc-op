# Calc-OP

Calculadora simples de lucro operacional para tráfego pago com banco de dados **SQLite**, **Apache + PHP 8.3** e **Dockerfile** pronto para **EasyPanel**.

## Funcionalidades

- **Entradas:**
  - Gasto em Ads (`R$`)
  - Imposto sobre Ads (`%`)
  - Taxas por transação (`R$` ou `%`, com suporte a múltiplas taxas)
  - Ticket médio do produto (`R$`)
  - CPA atual (`R$`)
  - Período base dos dados em dias (padrão `1` dia)
- **Resultados:**
  - Lucro líquido, faturamento bruto, vendas estimadas, custo total, ROAS, ROI, margem líquida e CPA Break-even
  - Projeções para **7, 15 e 30 dias** mantendo os mesmos números
- **Histórico em SQLite:**
  - Salvar simulações, carregar simulações antigas e excluir registros

## Deploy no EasyPanel

1. Crie um novo serviço **App** no EasyPanel apontando para este repositório GitHub (`calc-op`).
2. Em **Build**, selecione **Dockerfile** (caminho padrão `Dockerfile`).
3. Em **Storage / Volumes** (recomendado para não perder o histórico ao atualizar), adicione um volume montado em:
   - Mount Path: `/var/www/html/data`
4. A aplicação escuta na porta `80` (Apache).

## Rodando localmente (sem Docker)

```bash
php -S localhost:8000 -t public
```

Acesse `http://localhost:8000`.
