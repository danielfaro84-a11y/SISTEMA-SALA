# Sumário Visual - Análise de Links

## 🟢 O QUE ESTÁ BOM ✅

### Padrão Correto em header.php
```
views/layout/header.php → Link correto com BASE_URL
├─ Dashboard: BASE_URL + "views/dashboard/index.php" ✅
├─ Salas: BASE_URL + "views/salas/listar.php" ✅
├─ Equipamentos: BASE_URL + "views/equipamentos/listar.php" ✅
├─ Chamados: BASE_URL + "views/chamados/listar.php" ✅
├─ Manutenção: BASE_URL + "views/manutencao/painel.php" ✅
├─ TV: BASE_URL + "views/tv/painel_tv.php" ✅
└─ Logout: BASE_URL + "views/logout.php" ✅
```

### Caminhos Estáticos
```
✅ CSS em login.php: ../assets/css/style.css
✅ CSS em header.php: ../../assets/css/style.css  
✅ JS em footer.php: ../../assets/js/app.js
```

### Redirecionamentos Relativos (Funcionam)
```
✅ login.php → dashboard/index.php
✅ logout.php → login.php
✅ reservar.php → calendario.php, detalhes.php
```

---

## 🔴 ERRO CRÍTICO ❌

### JavaScript em calendario.php
```javascript
// ERRO - Caminho incorreto no servidor
events: {
    url: '/views/salas/api_reservas.php'  // ❌ FALTA /sistema_salas_v3_avancado
}

// CORRETO
events: {
    url: '/sistema_salas_v3_avancado/views/salas/api_reservas.php'  // ✅
    // OU melhor:
    url: '<?php echo rtrim(BASE_URL, '/'); ?>/views/salas/api_reservas.php'
}
```

**Impacto:** Calendário não carrega eventos! 🚫

---

## 🟡 INCONSISTÊNCIAS (Funcionam mas não são consistentes)

### dashboard/index.php
```php
// ❌ INCONSISTENTE - Mistura padrões
<a href="../salas/listar.php">Salas</a>        // Relativo
<a href="../equipamentos/listar.php">Eq</a>   // Relativo

// ✅ CONSISTENTE (como em header.php)
<a href="<?php echo BASE_URL; ?>views/salas/listar.php">Salas</a>
```

### salas/listar.php
```php
// ⚠️ Relativo dentro da mesma seção (OK, mas sem padrão)
<a href="detalhes.php?sala_id=<?php echo $s['id']; ?>">Detalhes</a>
```

### salas/calendario.php
```php
// ⚠️ Relativo dentro da mesma seção (OK, mas sem padrão)
<a href="detalhes.php?sala_id=...">Detalhes</a>
```

---

## 📊 Matriz de Problemas

```
┌─ ARQUIVO ─────────────────────┬─ LINHA ─┬─ PROBLEMA ──────────┬─ CRÍTICO ──┐
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ calendario.php                 │ ~80    │ JS URL incorreta    │ 🔴 SIM     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ dashboard/index.php            │ 44-49  │ Links relativos     │ 🟡 NÃO     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ login.php                      │ header │ Redirect relativo   │ 🟡 NÃO     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ logout.php                     │ header │ Redirect relativo   │ 🟡 NÃO     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ reservar.php                   │ múlt.  │ Redirects relativos │ 🟡 NÃO     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ salas/listar.php               │ 39     │ Link relativo       │ 🟡 NÃO     │
├────────────────────────────────┼────────┼─────────────────────┼────────────┤
│ salas/detalhes.php             │ 51     │ Link relativo       │ 🟡 NÃO     │
└────────────────────────────────┴────────┴─────────────────────┴────────────┘
```

---

## 🎯 Ordem de Prioridade

```
1. 🔴 URGENTE: Corrigir calendario.php (JS)
   └─ Impacto: Calendário não funciona
   
2. 🟡 IMPORTANTE: Padronizar dashboard/index.php
   └─ Impacto: Consistência visual
   
3. 🟢 OPCIONAL: Padronizar login.php, logout.php, reservar.php
   └─ Impacto: Manutenção futura facilitada
```

---

## 🔄 Estrutura de Caminhos Entendida

```
/xampp/htdocs/
└─ sistema_salas_v3_avancado/              (BASE_URL = /sistema_salas_v3_avancado/)
   ├─ index.php
   ├─ config/path.php                      (Define BASE_URL)
   ├─ assets/
   │  ├─ css/style.css
   │  └─ js/app.js
   └─ views/
      ├─ login.php
      ├─ logout.php
      ├─ layout/
      │  ├─ header.php                     ✅ BOM: Usa BASE_URL
      │  └─ footer.php
      ├─ dashboard/
      │  └─ index.php                      ⚠️ Usa relativos
      ├─ salas/
      │  ├─ listar.php                     ⚠️ Usa relativos
      │  ├─ detalhes.php                   ⚠️ Usa relativos
      │  ├─ calendario.php                 ❌ JS ERRO
      │  ├─ reservar.php
      │  └─ api_reservas.php               (Alvo correto)
      ├─ equipamentos/
      │  └─ listar.php
      ├─ chamados/
      │  └─ listar.php
      ├─ manutencao/
      │  └─ painel.php
      └─ tv/
         └─ painel_tv.php
```

---

## 💡 Dica Rápida para Correção

### Padrão Recomendado de Código

Para manter consistência em todo o projeto:

```php
<?php
// No início de arquivos que geram links
if (!defined('BASE_URL')) {
    require_once(__DIR__ . '/../config/path.php');
}
?>

<!-- Links de Navegação -->
<a href="<?php echo BASE_URL; ?>views/dashboard/index.php">Ir para Dashboard</a>

<!-- Redirecionamentos -->
<?php
header("Location: " . rtrim(BASE_URL, '/') . "/views/login.php");
exit;
?>
```

---

## 📋 arquivos gerados

1. ✅ `ANALISE_LINKS.md` - Relatório completo e detalhado
2. ✅ `CORRECOES_PRATICAS.md` - Guia com código para corrigir
3. ✅ Este arquivo - Sumário visual rápido

