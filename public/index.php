<?php
declare(strict_types=1);
?><!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calc-OP | Calculadora de Lucro & Projeções</title>
    <style>
        :root {
            --bg: #0b1120;
            --surface: #111827;
            --surface-2: #1e293b;
            --border: #334155;
            --text: #f8fafc;
            --muted: #94a3b8;
            --primary: #3b82f6;
            --primary-hover: #2563eb;
            --success: #10b981;
            --success-bg: rgba(16, 185, 129, 0.12);
            --danger: #ef4444;
            --danger-bg: rgba(239, 68, 68, 0.12);
            --warning: #f59e0b;
            --radius: 12px;
        }
        * { box-sizing: border-box; margin: 0; padding: 0; }
        body {
            font-family: -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, Inter, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.5;
            padding: 24px 16px 48px;
        }
        .container {
            max-width: 1200px;
            margin: 0 auto;
        }
        header {
            display: flex;
            flex-wrap: wrap;
            justify-content: space-between;
            align-items: center;
            gap: 12px;
            margin-bottom: 24px;
            padding-bottom: 16px;
            border-bottom: 1px solid var(--border);
        }
        header h1 {
            font-size: 1.5rem;
            font-weight: 700;
            letter-spacing: -0.02em;
        }
        header p {
            color: var(--muted);
            font-size: 0.9rem;
        }
        .badge {
            background: var(--surface-2);
            border: 1px solid var(--border);
            color: var(--muted);
            padding: 4px 10px;
            border-radius: 999px;
            font-size: 0.78rem;
        }
        .grid {
            display: grid;
            grid-template-columns: 420px 1fr;
            gap: 20px;
            align-items: start;
        }
        @media (max-width: 960px) {
            .grid { grid-template-columns: 1fr; }
        }
        .card {
            background: var(--surface);
            border: 1px solid var(--border);
            border-radius: var(--radius);
            padding: 20px;
        }
        .card-title {
            font-size: 1.05rem;
            font-weight: 600;
            margin-bottom: 16px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        .form-group {
            margin-bottom: 14px;
        }
        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 12px;
        }
        label {
            display: block;
            font-size: 0.82rem;
            color: var(--muted);
            margin-bottom: 5px;
            font-weight: 500;
        }
        input, select {
            width: 100%;
            background: var(--bg);
            border: 1px solid var(--border);
            color: var(--text);
            border-radius: 8px;
            padding: 9px 11px;
            font-size: 0.95rem;
            outline: none;
            transition: border-color 0.15s;
        }
        input:focus, select:focus {
            border-color: var(--primary);
        }
        .fees-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin: 16px 0 8px;
        }
        .fees-header span {
            font-size: 0.85rem;
            font-weight: 600;
            color: var(--text);
        }
        .fee-item {
            display: grid;
            grid-template-columns: 1.2fr 82px 1fr 34px;
            gap: 8px;
            margin-bottom: 8px;
            align-items: center;
        }
        .btn {
            cursor: pointer;
            border: none;
            border-radius: 8px;
            padding: 10px 14px;
            font-size: 0.9rem;
            font-weight: 600;
            transition: background 0.15s, opacity 0.15s;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 6px;
        }
        .btn-primary { background: var(--primary); color: #fff; }
        .btn-primary:hover { background: var(--primary-hover); }
        .btn-success { background: var(--success); color: #06281e; }
        .btn-success:hover { opacity: 0.9; }
        .btn-ghost {
            background: var(--surface-2);
            color: var(--text);
            border: 1px solid var(--border);
            padding: 6px 10px;
            font-size: 0.8rem;
        }
        .btn-ghost:hover { background: var(--border); }
        .btn-danger-icon {
            background: var(--danger-bg);
            color: var(--danger);
            border: 1px solid rgba(239, 68, 68, 0.3);
            height: 36px;
            width: 34px;
            padding: 0;
        }
        .actions {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 10px;
            margin-top: 18px;
        }
        .kpi-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
            margin-bottom: 16px;
        }
        @media (max-width: 640px) {
            .kpi-grid { grid-template-columns: 1fr; }
        }
        .kpi {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
        }
        .kpi.profit-pos {
            background: var(--success-bg);
            border-color: rgba(16, 185, 129, 0.35);
        }
        .kpi.profit-neg {
            background: var(--danger-bg);
            border-color: rgba(239, 68, 68, 0.35);
        }
        .kpi-label {
            font-size: 0.78rem;
            color: var(--muted);
            margin-bottom: 4px;
        }
        .kpi-value {
            font-size: 1.35rem;
            font-weight: 700;
        }
        .kpi.profit-pos .kpi-value { color: var(--success); }
        .kpi.profit-neg .kpi-value { color: var(--danger); }
        .kpi-sub {
            font-size: 0.78rem;
            color: var(--muted);
            margin-top: 3px;
        }
        .breakdown {
            background: var(--bg);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
            margin-bottom: 18px;
            font-size: 0.88rem;
        }
        .breakdown-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
            border-bottom: 1px dashed rgba(51, 65, 85, 0.6);
        }
        .breakdown-row:last-child { border-bottom: none; }
        .proj-grid {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 12px;
        }
        @media (max-width: 720px) {
            .proj-grid { grid-template-columns: 1fr; }
        }
        .proj-card {
            background: var(--surface-2);
            border: 1px solid var(--border);
            border-radius: 10px;
            padding: 14px;
        }
        .proj-card h3 {
            font-size: 0.95rem;
            margin-bottom: 10px;
            color: var(--primary);
        }
        .proj-line {
            display: flex;
            justify-content: space-between;
            font-size: 0.83rem;
            margin-bottom: 5px;
            color: var(--muted);
        }
        .proj-line strong { color: var(--text); }
        .proj-profit {
            margin-top: 10px;
            padding-top: 8px;
            border-top: 1px solid var(--border);
            display: flex;
            justify-content: space-between;
            font-weight: 700;
            font-size: 0.95rem;
        }
        .text-pos { color: var(--success) !important; }
        .text-neg { color: var(--danger) !important; }
        .history-section { margin-top: 24px; }
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 0.86rem;
        }
        th, td {
            text-align: left;
            padding: 10px 8px;
            border-bottom: 1px solid var(--border);
        }
        th {
            color: var(--muted);
            font-weight: 600;
            font-size: 0.78rem;
            text-transform: uppercase;
        }
        .table-wrap { overflow-x: auto; }
        .alert {
            padding: 10px 12px;
            border-radius: 8px;
            font-size: 0.86rem;
            margin-bottom: 12px;
            display: none;
        }
        .alert.error {
            display: block;
            background: var(--danger-bg);
            border: 1px solid rgba(239, 68, 68, 0.35);
            color: #fecaca;
        }
        .alert.ok {
            display: block;
            background: var(--success-bg);
            border: 1px solid rgba(16, 185, 129, 0.35);
            color: #a7f3d0;
        }
    </style>
</head>
<body>
<div class="container">
    <header>
        <div>
            <h1>Calc-OP</h1>
            <p>Calculadora de Lucro da Operação &amp; Projeções (7, 15 e 30 dias)</p>
        </div>
        <span class="badge">SQLite + Apache</span>
    </header>

    <div class="grid">
        <!-- Formulário -->
        <section class="card">
            <div class="card-title">Parâmetros da Operação</div>
            <div id="alertBox" class="alert"></div>

            <form id="calcForm">
                <div class="form-row">
                    <div class="form-group">
                        <label for="label">Nome da simulação (opcional)</label>
                        <input type="text" id="label" placeholder="Ex: Produto X - Escala">
                    </div>
                    <div class="form-group">
                        <label for="period_days">Período dos dados (dias)</label>
                        <input type="number" id="period_days" min="1" step="1" value="1" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="ad_spend">Gasto em Ads (R$)</label>
                        <input type="number" id="ad_spend" min="0" step="0.01" value="500" required>
                    </div>
                    <div class="form-group">
                        <label for="ad_tax_percent">Imposto sobre Ads (%)</label>
                        <input type="number" id="ad_tax_percent" min="0" step="0.01" value="12" required>
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="avg_ticket">Ticket Médio (R$)</label>
                        <input type="number" id="avg_ticket" min="0" step="0.01" value="197" required>
                    </div>
                    <div class="form-group">
                        <label for="cpa">CPA Atual (R$)</label>
                        <input type="number" id="cpa" min="0.01" step="0.01" value="45" required>
                    </div>
                </div>

                <div class="fees-header">
                    <span>Taxas por Transação</span>
                    <button type="button" class="btn btn-ghost" id="addFeeBtn">+ Adicionar Taxa</button>
                </div>
                <div id="feesContainer"></div>

                <div class="actions">
                    <button type="submit" class="btn btn-primary">Calcular</button>
                    <button type="button" class="btn btn-success" id="saveBtn">Salvar no Histórico</button>
                </div>
            </form>
        </section>

        <!-- Resultados -->
        <section class="card">
            <div class="card-title">
                <span>Resultado Atual</span>
                <span class="badge" id="periodBadge">Base: 1 dia</span>
            </div>

            <div class="kpi-grid">
                <div class="kpi" id="profitCard">
                    <div class="kpi-label">Lucro Líquido</div>
                    <div class="kpi-value" id="kpiProfit">R$ 0,00</div>
                    <div class="kpi-sub" id="kpiMargin">Margem: 0% • ROI: 0%</div>
                </div>
                <div class="kpi">
                    <div class="kpi-label">Faturamento Bruto</div>
                    <div class="kpi-value" id="kpiRevenue">R$ 0,00</div>
                    <div class="kpi-sub" id="kpiConversions">0 vendas • ROAS 0.00x</div>
                </div>
                <div class="kpi">
                    <div class="kpi-label">CPA Break-even</div>
                    <div class="kpi-value" id="kpiBreakEven">R$ 0,00</div>
                    <div class="kpi-sub" id="kpiTotalCost">Custo total: R$ 0,00</div>
                </div>
            </div>

            <div class="breakdown" id="breakdownBox"></div>

            <div class="card-title" style="margin-top: 8px;">Projeções (mantendo os mesmos números)</div>
            <div class="proj-grid" id="projectionsGrid"></div>
        </section>
    </div>

    <!-- Histórico SQLite -->
    <section class="card history-section">
        <div class="card-title">
            <span>Histórico Salvo (SQLite)</span>
            <button type="button" class="btn btn-ghost" id="refreshHistoryBtn">Atualizar</button>
        </div>
        <div class="table-wrap">
            <table>
                <thead>
                    <tr>
                        <th>Data</th>
                        <th>Simulação</th>
                        <th>Ads</th>
                        <th>Imp. Ads</th>
                        <th>Ticket</th>
                        <th>CPA</th>
                        <th>Lucro Líquido</th>
                        <th>Ações</th>
                    </tr>
                </thead>
                <tbody id="historyBody">
                    <tr><td colspan="8" style="color: var(--muted);">Carregando...</td></tr>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>
const fmtBRL = (v) => Number(v || 0).toLocaleString('pt-BR', { style: 'currency', currency: 'BRL' });
const fmtNum = (v) => Number(v || 0).toLocaleString('pt-BR', { minimumFractionDigits: 2, maximumFractionDigits: 2 });

const feesContainer = document.getElementById('feesContainer');
const alertBox = document.getElementById('alertBox');

function showAlert(msg, type = 'ok') {
    alertBox.textContent = msg;
    alertBox.className = 'alert ' + type;
    if (type === 'ok') {
        setTimeout(() => { alertBox.className = 'alert'; }, 3500);
    }
}

function addFeeRow(name = '', type = 'percent', value = '') {
    const row = document.createElement('div');
    row.className = 'fee-item';
    row.innerHTML = `
        <input type="text" class="fee-name" placeholder="Nome (ex: Gateway)" value="${escapeHtml(name)}">
        <select class="fee-type">
            <option value="percent" ${type === 'percent' ? 'selected' : ''}>%</option>
            <option value="fixed" ${type === 'fixed' ? 'selected' : ''}>R$</option>
        </select>
        <input type="number" class="fee-value" min="0" step="0.01" placeholder="Valor" value="${value}">
        <button type="button" class="btn btn-danger-icon" title="Remover taxa">&times;</button>
    `;
    row.querySelector('.btn-danger-icon').addEventListener('click', () => {
        row.remove();
        runCalculation(false);
    });
    row.querySelectorAll('input, select').forEach(el => {
        el.addEventListener('input', () => runCalculation(false));
    });
    feesContainer.appendChild(row);
}

function escapeHtml(str) {
    return String(str ?? '')
        .replace(/&/g, '&amp;')
        .replace(/</g, '&lt;')
        .replace(/>/g, '&gt;')
        .replace(/"/g, '&quot;');
}

function collectPayload(save = false) {
    const fees = [];
    document.querySelectorAll('.fee-item').forEach((row, idx) => {
        const val = parseFloat(row.querySelector('.fee-value').value);
        if (!isNaN(val) && val >= 0) {
            fees.push({
                name: row.querySelector('.fee-name').value.trim() || `Taxa ${idx + 1}`,
                type: row.querySelector('.fee-type').value,
                value: val
            });
        }
    });

    return {
        label: document.getElementById('label').value.trim(),
        period_days: parseInt(document.getElementById('period_days').value || '1', 10),
        ad_spend: parseFloat(document.getElementById('ad_spend').value || '0'),
        ad_tax_percent: parseFloat(document.getElementById('ad_tax_percent').value || '0'),
        avg_ticket: parseFloat(document.getElementById('avg_ticket').value || '0'),
        cpa: parseFloat(document.getElementById('cpa').value || '0'),
        fees,
        save
    };
}

async function runCalculation(save = false) {
    alertBox.className = 'alert';
    const payload = collectPayload(save);

    try {
        const res = await fetch('api.php?action=calculate', {
            method: 'POST',
            headers: { 'Content-Type': 'application/json' },
            body: JSON.stringify(payload)
        });
        const json = await res.json();
        if (!json.ok) {
            showAlert(json.error || 'Erro ao calcular.', 'error');
            return;
        }
        renderResult(json.data);
        if (save) {
            showAlert('Simulação salva no SQLite!', 'ok');
            loadHistory();
        }
    } catch (err) {
        showAlert('Falha de comunicação com a API.', 'error');
    }
}

function renderResult(data) {
    const s = data.summary;
    const inp = data.inputs;

    document.getElementById('periodBadge').textContent =
        `Base: ${inp.period_days} ${inp.period_days === 1 ? 'dia' : 'dias'}`;

    const profitCard = document.getElementById('profitCard');
    profitCard.className = 'kpi ' + (s.net_profit >= 0 ? 'profit-pos' : 'profit-neg');

    document.getElementById('kpiProfit').textContent = fmtBRL(s.net_profit);
    document.getElementById('kpiMargin').textContent =
        `Margem: ${fmtNum(s.margin_percent)}% • ROI: ${fmtNum(s.roi_percent)}%`;

    document.getElementById('kpiRevenue').textContent = fmtBRL(s.gross_revenue);
    document.getElementById('kpiConversions').textContent =
        `${fmtNum(s.conversions)} vendas • ROAS ${fmtNum(s.roas)}x`;

    document.getElementById('kpiBreakEven').textContent = fmtBRL(s.break_even_cpa);
    document.getElementById('kpiTotalCost').textContent = `Custo total: ${fmtBRL(s.total_cost)}`;

    const feeLines = inp.fees.map(f => {
        const tag = f.type === 'percent' ? `${fmtNum(f.value)}%` : fmtBRL(f.value) + '/venda';
        return `<div class="breakdown-row"><span>${escapeHtml(f.name)} (${tag})</span><span>-${fmtBRL(f.amount)}</span></div>`;
    }).join('');

    document.getElementById('breakdownBox').innerHTML = `
        <div class="breakdown-row"><span>Faturamento Bruto</span><strong>${fmtBRL(s.gross_revenue)}</strong></div>
        <div class="breakdown-row"><span>Gasto em Ads</span><span>-${fmtBRL(s.ad_spend)}</span></div>
        <div class="breakdown-row"><span>Imposto sobre Ads (${fmtNum(inp.ad_tax_percent)}%)</span><span>-${fmtBRL(s.ad_tax_amount)}</span></div>
        ${feeLines}
        <div class="breakdown-row"><span><strong>Total em Taxas por Transação</strong></span><span>-${fmtBRL(s.total_transaction_fees)}</span></div>
        <div class="breakdown-row"><span><strong>Lucro Líquido</strong></span><strong class="${s.net_profit >= 0 ? 'text-pos' : 'text-neg'}">${fmtBRL(s.net_profit)}</strong></div>
    `;

    const projGrid = document.getElementById('projectionsGrid');
    projGrid.innerHTML = ['7', '15', '30'].map(days => {
        const p = data.projections[days];
        const cls = p.net_profit >= 0 ? 'text-pos' : 'text-neg';
        return `
            <div class="proj-card">
                <h3>${p.days} Dias</h3>
                <div class="proj-line"><span>Vendas</span><strong>${fmtNum(p.conversions)}</strong></div>
                <div class="proj-line"><span>Gasto Ads</span><strong>${fmtBRL(p.ad_spend)}</strong></div>
                <div class="proj-line"><span>Imposto Ads</span><strong>${fmtBRL(p.ad_tax_amount)}</strong></div>
                <div class="proj-line"><span>Taxas Transação</span><strong>${fmtBRL(p.transaction_fees)}</strong></div>
                <div class="proj-line"><span>Faturamento</span><strong>${fmtBRL(p.gross_revenue)}</strong></div>
                <div class="proj-profit">
                    <span>Lucro</span>
                    <span class="${cls}">${fmtBRL(p.net_profit)}</span>
                </div>
            </div>
        `;
    }).join('');
}

let historyItems = [];

async function loadHistory() {
    const tbody = document.getElementById('historyBody');
    try {
        const res = await fetch('api.php?action=list');
        const json = await res.json();
        historyItems = json.items || [];

        if (historyItems.length === 0) {
            tbody.innerHTML = '<tr><td colspan="8" style="color: var(--muted);">Nenhuma simulação salva ainda.</td></tr>';
            return;
        }

        tbody.innerHTML = historyItems.map(item => {
            const cls = item.net_profit >= 0 ? 'text-pos' : 'text-neg';
            return `
                <tr>
                    <td>${escapeHtml(item.created_at)}</td>
                    <td>${escapeHtml(item.label || 'Sem nome')}</td>
                    <td>${fmtBRL(item.ad_spend)}</td>
                    <td>${fmtNum(item.ad_tax_percent)}%</td>
                    <td>${fmtBRL(item.avg_ticket)}</td>
                    <td>${fmtBRL(item.cpa)}</td>
                    <td class="${cls}"><strong>${fmtBRL(item.net_profit)}</strong></td>
                    <td>
                        <button type="button" class="btn btn-ghost" onclick="loadSimulation(${item.id})">Carregar</button>
                        <button type="button" class="btn btn-ghost" style="color: var(--danger);" onclick="deleteSimulation(${item.id})">Excluir</button>
                    </td>
                </tr>
            `;
        }).join('');
    } catch (e) {
        tbody.innerHTML = '<tr><td colspan="8" style="color: var(--danger);">Erro ao carregar histórico.</td></tr>';
    }
}

window.loadSimulation = function(id) {
    const item = historyItems.find(x => x.id === id);
    if (!item) return;

    document.getElementById('label').value = item.label || '';
    document.getElementById('period_days').value = item.period_days || 1;
    document.getElementById('ad_spend').value = item.ad_spend;
    document.getElementById('ad_tax_percent').value = item.ad_tax_percent;
    document.getElementById('avg_ticket').value = item.avg_ticket;
    document.getElementById('cpa').value = item.cpa;

    feesContainer.innerHTML = '';
    if (Array.isArray(item.fees) && item.fees.length > 0) {
        item.fees.forEach(f => addFeeRow(f.name, f.type, f.value));
    } else {
        addFeeRow('Gateway', 'percent', 4.99);
    }
    runCalculation(false);
    window.scrollTo({ top: 0, behavior: 'smooth' });
};

window.deleteSimulation = async function(id) {
    try {
        await fetch(`api.php?action=delete&id=${id}`, { method: 'DELETE' });
        loadHistory();
    } catch (e) {
        showAlert('Erro ao excluir simulação.', 'error');
    }
};

document.getElementById('addFeeBtn').addEventListener('click', () => addFeeRow('', 'percent', ''));
document.getElementById('calcForm').addEventListener('submit', (e) => {
    e.preventDefault();
    runCalculation(false);
});
document.getElementById('saveBtn').addEventListener('click', () => runCalculation(true));
document.getElementById('refreshHistoryBtn').addEventListener('click', loadHistory);

document.querySelectorAll('#calcForm input').forEach(el => {
    el.addEventListener('input', () => runCalculation(false));
});

// Taxas iniciais de exemplo
addFeeRow('Gateway', 'percent', '4.99');
addFeeRow('Taxa fixa', 'fixed', '2.00');
runCalculation(false);
loadHistory();
</script>
</body>
</html>
