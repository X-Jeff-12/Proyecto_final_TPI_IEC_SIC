<!DOCTYPE html>
<html lang="es">
<head>
<meta charset="UTF-8">
<title>Reporte Financiero – {{ $cfg['empresa'] ?? 'Car Wash Hernández' }}</title>
<style>
body{font-family:Helvetica,Arial,sans-serif;font-size:11px;color:#222;margin:30px}
h1{font-size:18px;border-bottom:2px solid #1a56db;padding-bottom:6px;margin-bottom:4px}
h2{font-size:14px;color:#1a56db;margin-top:18px}
table{width:100%;border-collapse:collapse;margin:8px 0 14px}
th,td{border:1px solid #ccc;padding:4px 6px;text-align:right}
th{background:#f0f4ff;font-weight:bold;text-align:center}
td:first-child,th:first-child{text-align:left}
.right{text-align:right}.center{text-align:center}
.section{page-break-inside:avoid}
.meta{color:#666;font-size:10px;margin-bottom:16px}
.total{font-weight:bold;background:#fafafa}
</style>
</head>
<body>
<h1>{{ $cfg['empresa'] ?? 'Car Wash Hernández' }}</h1>
<p class="meta">Reporte generado: {{ now()->format('d/m/Y H:i') }} &nbsp;|&nbsp; TMAR: {{ $cfg['tmar'] ?? 12 }}% &nbsp;|&nbsp; ISR: {{ $cfg['isr'] ?? 30 }}%</p>

{{-- ===== ESTADOS FINANCIEROS ===== --}}
<div class="section">
<h2>Estado de Resultados</h2>
<table>
<tr><th>Cuenta</th><th>Monto ($)</th></tr>
@foreach($e['er'] ?? [] as $fila)
<tr class="{{ ($fila['tipo'] ?? '') === 'total' ? 'total' : '' }}">
<td>{{ $fila['etiqueta'] ?? $fila['cuenta'] ?? '—' }}</td>
<td class="right">{{ number_format($fila['monto'] ?? 0, 2) }}</td>
</tr>
@endforeach
</table>
</div>

<div class="section">
<h2>Balance General</h2>
<table>
<tr><th>Cuenta</th><th>Saldo ($)</th></tr>
@foreach($e['bg'] ?? [] as $fila)
<tr class="{{ ($fila['tipo'] ?? '') === 'total' ? 'total' : '' }}">
<td>{{ $fila['etiqueta'] ?? $fila['cuenta'] ?? '—' }}</td>
<td class="right">{{ number_format($fila['monto'] ?? 0, 2) }}</td>
</tr>
@endforeach
</table>
</div>

{{-- ===== COSTOS ===== --}}
<div class="section">
<h2>Distribución de Costos por Servicio</h2>
<table>
<tr><th>Servicio</th><th>MD ($)</th><th>MOD ($)</th><th>CIF ($)</th><th>Costo Total ($)</th><th>Precio ($)</th><th>Margen (%)</th></tr>
@foreach($costos['filas'] ?? [] as $fila)
<tr>
<td>{{ $fila['nombre'] }}</td>
<td class="right">{{ number_format($fila['md'], 2) }}</td>
<td class="right">{{ number_format($fila['mod'], 2) }}</td>
<td class="right">{{ number_format($fila['cif'], 2) }}</td>
<td class="right">{{ number_format($fila['md'] + $fila['mod'] + $fila['cif'], 2) }}</td>
<td class="right">{{ number_format($fila['precio'], 2) }}</td>
<td class="right">{{ $fila['precio'] > 0 ? number_format((1 - ($fila['md']+$fila['mod']+$fila['cif'])/$fila['precio'])*100, 1) : '—' }}</td>
</tr>
@endforeach
</table>
</div>

{{-- ===== EVALUACIÓN DE INVERSIONES ===== --}}
@if(!empty($inversion['evals']))
<div class="section">
<h2>Evaluación Financiera de Alternativas</h2>
<table>
<tr><th>Alternativa</th><th>VPN ($)</th><th>TIR (%)</th><th>CAUE ($)</th><th>B/C</th><th>TIRV (%)</th><th>Decisión</th></tr>
@foreach($inversion['evals'] as $e2)
<tr>
<td>{{ $e2['alt']['nombre'] }}</td>
<td class="right">{{ number_format($e2['di']['vpn'], 2) }}</td>
<td class="right">{{ $e2['di']['tir'] !== null ? number_format($e2['di']['tir']*100, 2) : '—' }}</td>
<td class="right">{{ number_format($e2['di']['caue'], 2) }}</td>
<td class="right">{{ $e2['di']['bc'] !== null ? number_format($e2['di']['bc'], 4) : '—' }}</td>
<td class="right">{{ isset($e2['di']['tirv']) && $e2['di']['tirv'] !== null ? number_format($e2['di']['tirv']*100, 2) : '—' }}</td>
<td class="center">{{ $e2['di']['vpn'] > 0 ? '✓ Viable' : '✗ No viable' }}</td>
</tr>
@endforeach
</table>
@if($inversion['comparacion']['ganador'] ?? null)
<p><strong>Mejor alternativa (VPN):</strong> {{ $inversion['comparacion']['ganador']['alt']['nombre'] }}
 — VPN horizonte común: ${{ number_format($inversion['comparacion']['ganador']['vpn_hc_di'], 2) }}</p>
@endif
</div>
@endif

{{-- ===== TIR INCREMENTAL ===== --}}
@if(!empty($inversion['comparacion']['tir_incremental']['pares']))
<div class="section">
<h2>Análisis TIR Incremental</h2>
<table>
<tr><th>Comparación</th><th>TIR Incr. (%)</th><th>VPN Incr. ($)</th><th>Decisión</th></tr>
@foreach($inversion['comparacion']['tir_incremental']['pares'] as $par)
<tr>
<td>{{ $par['b'] }} vs {{ $par['a'] }}</td>
<td class="right">{{ $par['tir_incremental'] !== null ? number_format($par['tir_incremental']*100, 2) : '—' }}</td>
<td class="right">{{ number_format($par['vpn_incremental'], 2) }}</td>
<td>{{ $par['decision'] }}</td>
</tr>
@endforeach
</table>
<p><strong>Ganador TIR Incremental:</strong> {{ $inversion['comparacion']['tir_incremental']['ganador']['alt']['nombre'] ?? '—' }}</p>
</div>
@endif

<p style="color:#999;font-size:9px;margin-top:24px;border-top:1px solid #ddd;padding-top:6px">
Generado por SIC – Sistema Integrado Contable &amp; Financiero | Car Wash Hernández | {{ now()->format('d/m/Y H:i') }}
</p>
</body>
</html>
