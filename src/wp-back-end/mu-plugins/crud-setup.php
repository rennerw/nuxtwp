<?php
/**
 * Plugin Name: CRUD Setup — CORS + Custom Post Type
 * Description: Configura CORS para o Nuxt e registra o CPT de cadastro.
 * Version: 1.0
 *
 * Este arquivo fica em /wp-content/mu-plugins/ e é carregado
 * automaticamente pelo WordPress sem precisar ativar nada.
 */
add_action('init', function () {
    header('Access-Control-Allow-Origin: *');
    header('Access-Control-Allow-Methods: GET, POST, PUT, PATCH, DELETE, OPTIONS');
    header('Access-Control-Allow-Headers: Content-Type, Content-Disposition');

    if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
        status_header(204);
        exit;
    }
});

add_filter('rest_authentication_errors', '__return_true');

add_filter('user_has_cap', function ($caps, $reqs) {
    $caps['edit_posts']             = true;
    $caps['edit_post']              = true;
    $caps['edit_others_posts']      = true;
    $caps['edit_published_posts']   = true;
    $caps['delete_posts']           = true;
    $caps['delete_others_posts']    = true;
    $caps['delete_published_posts'] = true;
    $caps['publish_posts']          = true;
    $caps['upload_files']           = true;
    return $caps;
}, 10, 2);

add_action('init', function () {
    register_post_type('funcionarios', [
        'labels' => [
            'name'               => 'Funcionários',
            'singular_name'      => 'Funcionário',
            'add_new_item'       => 'Adicionar Funcionário',
            'edit_item'          => 'Editar Funcionário',
            'not_found'          => 'Nenhum funcionário encontrado',
        ],
        'public'       => false,        
        'show_ui'      => true,         
        'show_in_rest' => true,         
        'rest_base'    => 'funcionarios',
        'supports'     => ['title', 'custom-fields'],
        'menu_icon'    => 'dashicons-groups',
    ]);
});

add_action('rest_api_init', function () {
    $campos = [
        'nome'       => 'string',
        'email'      => 'string',
        'senha'      => 'string',
        'cpf'        => 'string',
        'data_nasc'  => 'string',
        'img'        => 'string',
    ];

    foreach ($campos as $campo => $tipo) {
        register_post_meta('funcionarios', $campo, [
            'show_in_rest' => true,
            'single'       => true,
            'type'         => $tipo,
            'auth_callback' => '__return_true',
        ]);
    }
});

add_filter('rest_prepare_funcionarios', function ($response, $post, $request) {
    $data = $response->get_data();
    
    if (isset($data['acf']['senha'])) {
        $data['acf']['senha'] = '';
    }
    if(isset($data['meta']['senha'])) {
        $data['meta']['senha'] = '';
    }
    
    $response->set_data($data);
    return $response;
}, 10, 3);

/**
 * Valida o campos antes de inserir ou atualizar um funcionário via REST API.
 */
add_filter('rest_pre_insert_funcionarios', function ($prepared_post, $request) {
    $method = strtoupper($request->get_method());

    $meta = $request->get_param('meta');
    $acf  = $request->get_param('acf');

    $nome = $acf['nome'] ?? $meta['nome'] ?? '';
    $email = $acf['email'] ?? $meta['email'] ?? '';
    $senha = $acf['senha'] ?? $meta['senha'] ?? '';
    $cpf = $acf['cpf'] ?? $meta['cpf']  ?? '';
    $data_nasc = $acf['data_nasc'] ?? $meta['data_nasc'] ?? '';

    $errors = [];
    
    valida_nome($nome, $errors);
    valida_email($email, $errors);
    if( $method === 'POST' || ($method === 'PUT' && !empty($senha)) ) valida_senha($senha, $errors);
    if ( empty($senha) && $method === 'PUT' ) unset($errors['senha']);
    valida_cpf($cpf, $errors);
    valida_data_nasc($data_nasc, $errors);

    // gera hash de senha
    if (!empty($senha)) {
        $request->set_param('acf', array_merge($acf ?? [], [
            'senha' => wp_hash_password($senha)
        ]));
    }

    if (!empty($errors)) {
        return new WP_Error('validacao', 'Erro de validação', [
            'status' => 400,
            'errors' => $errors
        ]);
    }
    

    return $prepared_post;
}, 10, 2);

function valida_nome($nome, &$errors) {
    if (empty($nome)) {
        $errors['nome']['obrigatorio'] = "O campo nome é obrigatório.";
    }
    if (strlen($nome) > 100) {
        $errors['nome']['max'] = "O campo nome é muito grande. Máximo de 100 caracteres.";
    }
}

function valida_email($email, &$errors) {
    if (empty($email)) {
        $errors['email']['obrigatorio'] = 'O campo email é obrigatório.';
        return;
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $errors['email']['invalido'] = 'O campo email é inválido';
    }
    if (strlen($email) > 100) {
        $errors['email']['max'] = 'O campo email é muito grande. Máximo de 100 caracteres.';
    }

}

function valida_senha($senha, &$errors) {
    if (empty($senha)) {
        $errors['senha']['obrigatorio'] = 'O campo senha é obrigatório.';
        return;
    }
    
    if (strlen($senha) < 8) {
        $errors['senha']['min'] = 'O campo senha é muito curto. Mínimo de 8 caracteres.';
    }
    
}

function valida_cpf($cpf, &$errors) {
    if( empty($cpf) ) {
        $errors['cpf']['obrigatorio'] = 'O campo CPF é obrigatório.';
        return;
    }
    
    $cpf = preg_replace('/[^\d]/', '', $cpf);
    if (!checa_cpf_valido($cpf)) {
        $errors['cpf']['invalido'] = 'CPF inválido.';
    }
    
}

function valida_data_nasc($data_nasc, &$errors) {
    if (empty($data_nasc)) {
        $errors['data_nasc']['obrigatorio'] = 'O campo data de nascimento é obrigatório.';
        return;
    }
    
    $data_nasc_object = DateTime::createFromFormat('Y-m-d', $data_nasc);
    if (!$data_nasc_object) {
        $errors['data_nasc']['invalido'] = 'Data de nascimento inválida. Use o formato YYYY-MM-DD.';
    }
    if(strlen($data_nasc) > 10) {
        $errors['data_nasc']['max'] = 'Data de nascimento muito grande. Use o formato YYYY-MM-DD.';
    }
    
}

function checa_cpf_valido($cpf) {
    if (strlen($cpf) !== 11 || preg_match('/^(\d)\1+$/', $cpf)) return false;

    $soma = 0;
    for ($i = 0; $i < 9; $i++) $soma += intval($cpf[$i]) * (10 - $i);
    $resto = ($soma * 10) % 11;
    if ($resto == 10 || $resto == 11) $resto = 0;
    if ($resto != intval($cpf[9])) return false;

    $soma = 0;
    for ($i = 0; $i < 10; $i++) $soma += intval($cpf[$i]) * (11 - $i);
    $resto = ($soma * 10) % 11;
    if ($resto == 10 || $resto == 11) $resto = 0;
    if ($resto != intval($cpf[10])) return false;

    return true;
}
