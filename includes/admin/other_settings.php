<?php

$groups = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_groups', function($new_group, $group){
    if(!$group["active"]) return $new_group;
    $new_group[$group["id"]] = "{$group["name"]}";
    return $new_group;
});

$taxes = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_taxes', function($new_tax, $tax){
    if(!$tax["active"]) return $new_tax;
    $new_tax[$tax["id"]] = "{$tax["name"]}";
    return $new_tax;
}, ['' => 'Sin impuesto seleccionado']);

$document_types = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_document_types', function($new_document_type, $document_type){
    if(!$document_type['active']) return $new_document_type;
    $new_document_type[$document_type["id"]] = "{$document_type["type"]} - {$document_type["code"]} - {$document_type["description"]}";
    return $new_document_type;
});

$sellers = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_sellers', function($new_seller, $seller){
    if(!$seller["active"]) return $new_seller;
    $new_seller[$seller["id"]] = "{$seller["username"]} - {$seller["first_name"]} {$seller["last_name"]}";
    return $new_seller;
});

$payments = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_payments', function($new_payment, $payment){
    if(!$payment["active"]) return $new_payment;
    $new_payment[$payment["id"]] = "{$payment["name"]}";
    return $new_payment;
});

$warehouses = $this->get_data_options('wc_siigo_integration', 'Integration_Siigo_WC::get_warehouses', function($new_warehouse, $warehouse){
    if(!$warehouse["active"]) return $new_warehouse;
    $new_warehouse[$warehouse["id"]] = "{$warehouse["name"]}";
    return $new_warehouse;
});

$config = get_option('woocommerce_wc_siigo_integration_settings', []);

if(isset($config['webhook']['company_key'])){
    $webhook = [
        'webhook_button'  => array(
            'title' => 'Sincronización de productos mediante webhook habibilitada',
            'type'  => 'title'
        )
    ];
}else{
    $webhook = [
        'webhook_button'  => array(
            'title' => 'Sincronización de productos mediante webhook',
            'type'  => 'button',
            'class' => 'button-secondary siigo-sync-webhook',
            'description' => "Habilita la sincronización automática de productos desde Siigo a WooCommerce.",
            'custom_attributes' => [
                'data-nonce' => wp_create_nonce( 'integration_siigo_sync_webhook' ),
            ],
            'text' => 'Habilitar Webhook',
        )
    ];
}

return [
    'catalogs' => array(
        'title' => __( 'Catálogos' ),
        'type'  => 'title'
    ),
    'account_group' => array(
        'title' => __( 'Clasificación de inventario' ),
        'type' => 'select',
        'class' => 'wc-enhanced-select',
        'options'  => $groups,
        'default' => '',
        'description' => __( 'Los nuevos productos o servicios que se creen serán agrupados con esta clasificación' ),
        'desc_tip' => false
    ),
    'tax' => array(
        'title' => __( 'Identificador único del impuesto' ),
        'type' => 'select',
        'class' => 'wc-enhanced-select',
        'options'  => $taxes,
        'default' => '',
        'description' => __( 'El IVA que desea que se muestre en el detalle de la factura. Se recomienda incluir el IVA en los precios de los productos' ),
        'desc_tip' => false
    ),
    'document_type' => array(
        'title' => __( 'Identificador del comprobante' ),
        'type' => 'select',
        'class' => 'wc-enhanced-select',
        'options'  => $document_types,
        'default' => '',
        'description' => __( 'Es el tipo de comprobante utilizado para la generación de la factura' ),
        'desc_tip' => false
    ),
    'payment' =>  array(
        'title' => __( 'Medio de pago' ),
        'type' => 'select',
        'class'    => 'wc-enhanced-select',
        'options'  => $payments,
        'default' => '',
        'description' => __( 'Medio de pago asociado a la factura' ),
        'desc_tip' => false
    ),
    'products' => array(
        'title' => __( 'Productos' ),
        'type'  => 'title'
    ),
    'min_stock_quantity' => array(
        'title' => __( 'Cantidad disponible para los productos' ),
        'type'  => 'number',
        'default' => 0,
        'description' => __( 'Cantidad de unidades disponibles para el producto. Si el valor es cero (0) por defecto, se tomará la existencia registrada en Siigo.' ),
        'desc_tip' => false,
        'custom_attributes' => [
            'min' => "0",
        ]
    ),
    'warehouse' => array(
        'title' => __( 'Bodega' ),
        'type' => 'select',
        'class'    => 'wc-enhanced-select',
        'options'  => $warehouses,
        'default' => '',
        'description' => __( 'Bodega asociada a los productos' ),
        'desc_tip' => false
    ),
    'sync_siigo_woo'  => array(
        'title' => 'Sincronizar productos Siigo -> WooCommerce',
        'type'  => 'button',
        'class' => 'button-secondary siigo-sync',
        'description' => "Sincroniza los productos de Siigo a WooCommerce",
        'text' => 'Sincronizar ahora',
    ),
    'sync_woo_siigo'  => array(
        'title' => 'Sincronizar productos WooCommerce -> Siigo',
        'type'  => 'button',
        'class' => 'button-secondary siigo-sync-woo-siigo',
        'description' => "Sincroniza los productos de WooCommerce a Siigo",
        'text' => 'Sincronizar ahora',
        'custom_attributes' => [
            'data-nonce' => wp_create_nonce( 'integration_siigo_sync_woo_siigo' ),
        ]
    ),
    'premium_survey' => array(
        'title' => 'Encuesta de version premium',
        'type' => 'button',
        'class' => 'button-primary siigo-send-premium-survey',
        'description' => 'Ayudanos a priorizar la version premium. Toma menos de 3 minutos.',
        'text' => 'Responder encuesta',
        'custom_attributes' => [
            'data-nonce' => wp_create_nonce( 'integration_siigo_send_premium_survey' ),
        ]
    ),
    ...$webhook,
    'invoice' => array(
        'title' => __( 'Factura' ),
        'type'  => 'title'
    ),
    'order_status_generate_invoice' => array(
        'title' => __( 'Estado del pedido' ),
        'type' => 'select',
        'class' => 'wc-enhanced-select',
        'options'  => wc_get_order_statuses(),
        'default' => 'wc-processing',
        'description' => __( 'El estado del pedido en el que se genera la factura' ),
        'desc_tip' => false
    ),
    'seller_generate_invoice' => array(
        'title' => __( 'Vendedor' ),
        'type' => 'select',
        'class'    => 'wc-enhanced-select',
        'options'  => $sellers,
        'default' => '',
        'description' => __( 'Vendedor asociado a la factura' ),
        'desc_tip' => false
    ),
    'send_dian' => array(
        'title' => __('Activar/Desactivar'),
        'type' => 'checkbox',
        'label' => __('Enviar facturas a la DIAN'),
        'default' => 'no'
    ),
    'dni_field' => array(
        'title' => __( 'Meta clave campo dni' ),
        'type'  => 'text',
        'placeholder' => 'dni',
        'description' => __( 'El campo que hace referencia al documento del cliente' ),
        'desc_tip' => true
    ),
    'observations' => array(
        'title' => __( 'Observaciones' ),
        'type'  => 'textarea',
        'placeholder' => '',
        'description' => __( 'Observaciones que se incluirán en la factura. Máximo 4.000 caracteres, campo opcional.' ),
        'desc_tip' => true,
        'custom_attributes' => [
            'maxlength' => '1000',
        ],
        'css' => 'width: 400px; height: 75px;',
    )
];