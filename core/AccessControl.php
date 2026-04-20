<?php
/**
 * Controle de Acesso Granular por Nível de Usuário
 * Define permissões específicas para cada nível
 */
class AccessControl {
    // Definição de níveis de usuário
    const NIVEL_ADMIN = 'admin';
    const NIVEL_REITORIA = 'reitoria';
    const NIVEL_NTI = 'nti';
    const NIVEL_APOIO = 'apoio';
    const NIVEL_MANUTENCAO = 'manutencao';
    const NIVEL_USUARIO = 'usuario';

    // Definição de permissões
    const PERM_VER_DASHBOARD = 'ver_dashboard';
    const PERM_VER_CALENDARIO = 'ver_calendario';
    const PERM_VER_SALAS = 'ver_salas';
    const PERM_CRIAR_SALAS = 'criar_salas';
    const PERM_EDITAR_SALAS = 'editar_salas';
    const PERM_VER_EQUIPAMENTOS = 'ver_equipamentos';
    const PERM_CRIAR_EQUIPAMENTOS = 'criar_equipamentos';
    const PERM_EDITAR_EQUIPAMENTOS = 'editar_equipamentos';
    const PERM_INVENTARIO_EQUIPAMENTOS = 'inventario_equipamentos';
    const PERM_VER_CHAMADOS = 'ver_chamados';
    const PERM_CRIAR_CHAMADOS = 'criar_chamados';
    const PERM_RESOLVER_CHAMADOS = 'resolver_chamados';
    const PERM_VER_RESERVAS = 'ver_reservas';
    const PERM_CRIAR_RESERVAS = 'criar_reservas';
    const PERM_APROVAR_RESERVAS = 'aprovar_reservas';
    const PERM_VER_USUARIOS = 'ver_usuarios';
    const PERM_CRIAR_USUARIOS = 'criar_usuarios';
    const PERM_EDITAR_USUARIOS = 'editar_usuarios';
    const PERM_VER_AUDITORIA = 'ver_auditoria';
    const PERM_VER_TV = 'ver_tv';

    /**
     * Matriz de permissões por nível
     */
    private static array $permissions = [
        self::NIVEL_ADMIN => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CALENDARIO,
            self::PERM_VER_SALAS,
            self::PERM_CRIAR_SALAS,
            self::PERM_EDITAR_SALAS,
            self::PERM_VER_EQUIPAMENTOS,
            self::PERM_CRIAR_EQUIPAMENTOS,
            self::PERM_EDITAR_EQUIPAMENTOS,
            self::PERM_INVENTARIO_EQUIPAMENTOS,
            self::PERM_VER_CHAMADOS,
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_RESOLVER_CHAMADOS,
            self::PERM_VER_RESERVAS,
            self::PERM_CRIAR_RESERVAS,
            self::PERM_APROVAR_RESERVAS,
            self::PERM_VER_USUARIOS,
            self::PERM_CRIAR_USUARIOS,
            self::PERM_EDITAR_USUARIOS,
            self::PERM_VER_AUDITORIA,
            self::PERM_VER_TV,
        ],

        self::NIVEL_REITORIA => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CALENDARIO,
            self::PERM_VER_SALAS,
            self::PERM_CRIAR_SALAS,
            self::PERM_EDITAR_SALAS,
            self::PERM_VER_EQUIPAMENTOS,
            self::PERM_CRIAR_EQUIPAMENTOS,
            self::PERM_EDITAR_EQUIPAMENTOS,
            self::PERM_INVENTARIO_EQUIPAMENTOS,
            self::PERM_VER_CHAMADOS,
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_RESOLVER_CHAMADOS,
            self::PERM_VER_RESERVAS,
            self::PERM_CRIAR_RESERVAS,
            self::PERM_APROVAR_RESERVAS,
            self::PERM_VER_USUARIOS,
            self::PERM_CRIAR_USUARIOS,
            self::PERM_EDITAR_USUARIOS,
            self::PERM_VER_AUDITORIA,
            self::PERM_VER_TV,
        ],

        self::NIVEL_NTI => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CALENDARIO,
            self::PERM_VER_SALAS,
            self::PERM_EDITAR_SALAS,
            self::PERM_VER_EQUIPAMENTOS,
            self::PERM_CRIAR_EQUIPAMENTOS,
            self::PERM_EDITAR_EQUIPAMENTOS,
            self::PERM_INVENTARIO_EQUIPAMENTOS,
            self::PERM_VER_CHAMADOS,
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_RESOLVER_CHAMADOS,
            self::PERM_VER_RESERVAS,
            self::PERM_CRIAR_RESERVAS,
            self::PERM_APROVAR_RESERVAS, // Apenas para laboratórios de informática e salas de metodologias
            self::PERM_VER_TV,
        ],

        self::NIVEL_APOIO => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CALENDARIO,
            self::PERM_VER_SALAS,
            self::PERM_CRIAR_SALAS,
            self::PERM_EDITAR_SALAS,
            self::PERM_VER_EQUIPAMENTOS,
            self::PERM_INVENTARIO_EQUIPAMENTOS, // Apenas ar-condicionado e TV
            self::PERM_VER_CHAMADOS,
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_VER_RESERVAS,
            self::PERM_CRIAR_RESERVAS,
            self::PERM_APROVAR_RESERVAS,
        ],

        self::NIVEL_MANUTENCAO => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CHAMADOS, // Apenas do setor dele
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_VER_EQUIPAMENTOS,
        ],

        self::NIVEL_USUARIO => [
            self::PERM_VER_DASHBOARD,
            self::PERM_VER_CALENDARIO,
            self::PERM_VER_SALAS,
            self::PERM_VER_EQUIPAMENTOS,
            self::PERM_CRIAR_CHAMADOS,
            self::PERM_VER_RESERVAS,
            self::PERM_CRIAR_RESERVAS,
        ],
    ];

    /**
     * Verifica se um usuário tem uma permissão específica
     */
    public static function hasPermission(string $userLevel, string $permission): bool {
        $normalizedLevel = strtolower(trim($userLevel));

        if (!isset(self::$permissions[$normalizedLevel])) {
            return false;
        }

        return in_array($permission, self::$permissions[$normalizedLevel], true);
    }

    /**
     * Verifica se um usuário tem qualquer uma das permissões
     */
    public static function hasAnyPermission(string $userLevel, array $permissions): bool {
        foreach ($permissions as $permission) {
            if (self::hasPermission($userLevel, $permission)) {
                return true;
            }
        }
        return false;
    }

    /**
     * Retorna todas as permissões de um nível
     */
    public static function getPermissions(string $userLevel): array {
        $normalizedLevel = strtolower(trim($userLevel));
        return self::$permissions[$normalizedLevel] ?? [];
    }

    /**
     * Verifica se um usuário pode acessar uma rota específica
     */
    public static function canAccessRoute(string $userLevel, string $route): bool {
        $routePermissions = self::getRoutePermissions($route);
        return self::hasAnyPermission($userLevel, $routePermissions);
    }

    /**
     * Mapeia rotas para permissões necessárias
     */
    private static function getRoutePermissions(string $route): array {
        $routeMap = [
            'dashboard' => [self::PERM_VER_DASHBOARD],
            'salas' => [self::PERM_VER_SALAS],
            'salas/cadastro' => [self::PERM_CRIAR_SALAS],
            'salas/calendario' => [self::PERM_VER_CALENDARIO],
            'equipamentos' => [self::PERM_VER_EQUIPAMENTOS],
            'equipamentos/cadastro' => [self::PERM_CRIAR_EQUIPAMENTOS],
            'equipamentos/inventario' => [self::PERM_INVENTARIO_EQUIPAMENTOS],
            'chamados' => [self::PERM_VER_CHAMADOS],
            'chamados/abrir' => [self::PERM_CRIAR_CHAMADOS],
            'reservas/solicitar' => [self::PERM_CRIAR_RESERVAS],
            'manutencao/aprovacao' => [self::PERM_APROVAR_RESERVAS],
            'usuarios' => [self::PERM_VER_USUARIOS],
            'usuarios/cadastro' => [self::PERM_CRIAR_USUARIOS],
            'auditoria' => [self::PERM_VER_AUDITORIA],
            'tv' => [self::PERM_VER_TV],
        ];

        return $routeMap[$route] ?? [];
    }

    /**
     * Verifica se usuário pode editar um equipamento específico
     */
    public static function canEditEquipment(string $userLevel, array $equipment): bool {
        // NTI pode editar qualquer equipamento
        if ($userLevel === self::NIVEL_NTI) {
            return true;
        }

        // Apoio pode editar apenas ar-condicionado e TV
        if ($userLevel === self::NIVEL_APOIO) {
            return in_array(strtolower($equipment['tipo'] ?? ''), ['ar condicionado', 'tv', 'ar-condicionado']);
        }

        // Admin e Reitoria podem editar tudo
        return in_array($userLevel, [self::NIVEL_ADMIN, self::NIVEL_REITORIA]);
    }

    /**
     * Verifica se usuário pode aprovar reserva para uma sala específica
     */
    public static function canApproveReservation(string $userLevel, array $reservation): bool {
        // Admin e Reitoria podem aprovar tudo
        if (in_array($userLevel, [self::NIVEL_ADMIN, self::NIVEL_REITORIA])) {
            return true;
        }

        // NTI pode aprovar apenas laboratórios de informática e salas de metodologias
        if ($userLevel === self::NIVEL_NTI) {
            $roomName = strtolower($reservation['nome_sala'] ?? '');
            return str_contains($roomName, 'laboratório') ||
                   str_contains($roomName, 'metodologia') ||
                   str_contains($roomName, 'informática');
        }

        // Apoio pode aprovar qualquer reserva
        if ($userLevel === self::NIVEL_APOIO) {
            return true;
        }

        return false;
    }

    /**
     * Filtra chamados por setor do usuário
     */
    public static function filterTicketsBySector(string $userLevel, array $tickets): array {
        // Manutenção e NTI veem apenas chamados do seu setor
        if (in_array($userLevel, [self::NIVEL_MANUTENCAO, self::NIVEL_NTI])) {
            $sectorMap = [
                self::NIVEL_MANUTENCAO => 'Manutenção',
                self::NIVEL_NTI => 'TI'
            ];
            $allowedSector = $sectorMap[$userLevel];

            return array_filter($tickets, function($ticket) use ($allowedSector) {
                return ($ticket['setor_responsavel'] ?? '') === $allowedSector;
            });
        }

        // Outros níveis veem todos os chamados
        return $tickets;
    }
}