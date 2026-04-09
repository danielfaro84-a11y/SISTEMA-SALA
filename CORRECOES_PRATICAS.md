# Guia de Correções - Links do Sistema

## 🔴 CORREÇÃO CRÍTICA (Implementar Imediatamente)

### 1. Corrigir erro em `views/salas/calendario.php`

**Arquivo:** `views/salas/calendario.php`  
**Linhas:** ~76-80  
**Problema:** JavaScript aponta para caminho incorreto

**Antes:**
```javascript
events: {
    url: '/views/salas/api_reservas.php',
```

**Depois:**
```php
<?php 
$baseUrl = rtrim(BASE_URL, '/'); 
?>
<script>
var calendar;
document.addEventListener('DOMContentLoaded', function(){
  var calendarEl = document.getElementById('calendar');
  calendar = new FullCalendar.Calendar(calendarEl, {
    initialView: 'timeGridWeek',
    headerToolbar: false,
    locale: 'pt-br',
    events: {
      url: '<?php echo $baseUrl; ?>/views/salas/api_reservas.php',
```

**Impacto:** Modo crítico - o calendário não carrega eventos sem esta correção!

---

## ⚠️ CORREÇÕES RECOMENDADAS (Padronização)

### 2. Corrigir `views/dashboard/index.php`

**Problema:** Links usam caminhos relativos enquanto header.php usa BASE_URL

**Links a Corrigir (Linhas 44-49):**

**Antes:**
```php
<a class="btn btn-primary" href="../salas/listar.php">Salas</a>
<a class="btn btn-primary" href="../equipamentos/listar.php">Equipamentos</a>
<a class="btn btn-outline-danger" href="../chamados/listar.php">Chamados</a>
<a class="btn btn-outline-warning" href="../manutencao/painel.php">Manutenção</a>
<a class="btn btn-uninassau" href="../salas/calendario.php">Calendário de Salas</a>
<a class="btn btn-outline-secondary" href="../tv/painel_tv.php" target="_blank">Painel TV</a>
```

**Depois:**
```php
<a class="btn btn-primary" href="<?php echo BASE_URL; ?>views/salas/listar.php">Salas</a>
<a class="btn btn-primary" href="<?php echo BASE_URL; ?>views/equipamentos/listar.php">Equipamentos</a>
<a class="btn btn-outline-danger" href="<?php echo BASE_URL; ?>views/chamados/listar.php">Chamados</a>
<a class="btn btn-outline-warning" href="<?php echo BASE_URL; ?>views/manutencao/painel.php">Manutenção</a>
<a class="btn btn-uninassau" href="<?php echo BASE_URL; ?>views/salas/calendario.php">Calendário de Salas</a>
<a class="btn btn-outline-secondary" href="<?php echo BASE_URL; ?>views/tv/painel_tv.php" target="_blank">Painel TV</a>
```

---

### 3. Corrigir `views/login.php`

**Problema:** Redirect relativo para dashboard

**Antes:**
```php
header("Location: dashboard/index.php");
```

**Depois:**
```php
header("Location: " . rtrim(BASE_URL, '/') . "/views/dashboard/index.php");
```

---

### 4. Corrigir `views/logout.php`

**Problema:** Redirect relativo para login

**Antes:**
```php
header("Location: login.php");
```

**Depois:**
```php
header("Location: " . BASE_URL . "views/login.php");
```

---

### 5. Corrigir `views/salas/reservar.php`

**Problema:** Redirects relativos

**Antes (Linha 9):**
```php
header('Location: calendario.php');
```

**Depois:**
```php
header('Location: ' . BASE_URL . 'views/salas/calendario.php');
```

**Antes (Linha 15):**
```php
header('Location: calendario.php');
```

**Depois:**
```php
header('Location: ' . BASE_URL . 'views/salas/calendario.php');
```

**Antes (Linha 27):**
```php
header("Location: detalhes.php?sala_id=$sala_id");
```

**Depois:**
```php
header("Location: " . BASE_URL . "views/salas/detalhes.php?sala_id=$sala_id");
```

**Antes (Linha 39):**
```php
header('Location: calendario.php');
```

**Depois:**
```php
header('Location: ' . BASE_URL . 'views/salas/calendario.php');
```

**Antes (Linha 46):**
```php
header("Location: detalhes.php?sala_id=$sala_id");
```

**Depois:**
```php
header("Location: " . BASE_URL . "views/salas/detalhes.php?sala_id=$sala_id");
```

---

### 6. Links Internos da Mesma Seção (Opcional)

**Nota:** Os seguintes links podem permanecer como relativos (dentro da mesma pasta) ou ser convertidos para BASE_URL. A escolha é de preferência:

**Opção A: Manter como Relativo (Funciona bem)**
```php
// Em views/salas/listar.php
<a href="detalhes.php?sala_id=<?php echo $s['id']; ?>">Detalhes</a>

// Em views/salas/detalhes.php
<a href="calendario.php">Voltar</a>
```

**Opção B: Converter para BASE_URL (Mais Consistente)**
```php
// Em views/salas/listar.php
<a href="<?php echo BASE_URL; ?>views/salas/detalhes.php?sala_id=<?php echo $s['id']; ?>">Detalhes</a>

// Em views/salas/detalhes.php
<a href="<?php echo BASE_URL; ?>views/salas/calendario.php">Voltar</a>
```

**Recomendação:** Opção A é mais prática para links dentro da mesma seção.

---

## 🧪 Checklist de Testes

Após implementar as correções:

- [ ] Verificar se o calendário em `/views/salas/calendario.php` carrega eventos
- [ ] Testar todos os links do dashboard
- [ ] Verificar redirecionamentos de login/logout
- [ ] Testar reservas e redirecionamentos de `reservar.php`
- [ ] Testar em diferentes pastas do projeto

---

## 📝 Notas

1. **BASE_URL** é definido em `config/path.php` como `/sistema_salas_v3_avancado/`
2. Usar `rtrim(BASE_URL, '/')` quando concatenar antes de caminhos com `/` inicial
3. Os arquivos em `assets/` podem permanecer com caminhos relativos de CSS/JS

