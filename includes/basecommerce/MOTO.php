<?php

/*
 * To change this license header, choose License Headers in Project Properties.
 * To change this template file, choose Tools | Templates
 * and open the template in the editor.
 */

/**
 * Description of MOTO
 *
 */
class MOTO {
    
    static $XS_PROCESSING_METHOD_KEY_ENTERED_TERMINAL = "Key Entered Terminal";
    static $XS_PROCESSING_METHOD_VIRTUAL_TERMINAL_GATEWAY = "Virtual Terminal / Gateway";
    
    static $XS_ORDER_FORMS_DESTROYED = "Destroyed";
    static $XS_ORDER_FORMS_RETAINED = "Retained";
    
    static $XS_OUTBOUND_MARKETING_CATALOG = "Catalog";
    static $XS_OUTBOUND_MARKETING_ENVELOPE = "Envelope";
    static $XS_OUTBOUND_MARKETING_POST_CARD = "Post Card";
    static $XS_OUTBOUND_MARKETING_PRINT_AD = "Print Ad";
    static $XS_OUTBOUND_MARKETING_OTHER = "Other";
    
    private $is_processing_method;
    private $is_order_forms;
    private $is_software_retain;
    private $io_outbound_marketing;
    private $ib_outbound_telemarketing_is_conducted;
    
    function __construct() {
        $this->io_outbound_marketing = array();
    }

    public function getProcessingMethods() {
        return $this->is_processing_method;
    }

    public function setProcessingMethod( $vs_processing_method) {
        $this->is_processing_method = $vs_processing_method;
    }

    public function getOrderForms() {
        return $this->is_order_forms;
    }

    public function setOrderForms( $vs_order_forms) {
        $this->is_order_forms = $vs_order_forms;
    }

    public function getSoftwareRetain() {
        return $this->is_software_retain;
    }

    public function setSoftwareRetain( $vs_software_retain) {
        $this->is_software_retain = $vs_software_retain;
    }

    public function getOutboundMarketing() {
        return $this->io_outbound_marketing;
    }

    public function addOutboundMarketing( $vs_outbound_marketing) {
        array_push( $this->io_outbound_marketing, $vs_outbound_marketing );
    }

    public function isOutboundTelemarketingIsConducted() {
        return $this->ib_outbound_telemarketing_is_conducted;
    }

    public function setOutboundTelemarketingIsConducted( $vb_outbound_telemarketing_is_conducted) {
        $this->ib_outbound_telemarketing_is_conducted = $vb_outbound_telemarketing_is_conducted;
    }
    
    public function getJSON() {
        
        $o_json = array();
        
        if ( !is_null( $this->is_processing_method ) ) {
            $o_json[ "moto_processing_method" ] = $this->is_processing_method; 
        }
        
        if ( !is_null( $this->is_order_forms ) ) { $o_json[ "moto_order_forms" ] = $this->is_order_forms; }
        if ( !is_null( $this->is_software_retain ) ) { $o_json[ "moto_software_retain" ] = $this->is_software_retain; }
        
        $o_outbound_marketing = array();
        for ( $n_index = 0, $n_size = count( $this->io_outbound_marketing ); $n_index < $n_size; $n_index++ ) {
            
            $s_outbound_marketing = $this->io_outbound_marketing[$n_index];
            
            array_push( $o_outbound_marketing, $s_outbound_marketing );
            
            switch( $s_outbound_marketing ) {
                case MOTO::$XS_OUTBOUND_MARKETING_CATALOG:
                    $o_json[ "moto_outbound_marketing_catalog" ] = $s_outbound_marketing;
                    break;
                case MOTO::$XS_OUTBOUND_MARKETING_ENVELOPE:
                    $o_json[ "moto_outbound_marketing_envelope" ] = $s_outbound_marketing;
                    break;
                case MOTO::$XS_OUTBOUND_MARKETING_OTHER:
                    $o_json[ "moto_outbound_marketing_other" ] = $s_outbound_marketing;
                    break;
                case MOTO::$XS_OUTBOUND_MARKETING_POST_CARD:
                    $o_json[ "moto_outbound_marketing_post" ] = $s_outbound_marketing;
                    break;
                case MOTO::$XS_OUTBOUND_MARKETING_PRINT_AD:
                    $o_json[ "moto_outbound_marketing_print" ] = $s_outbound_marketing;
                    break;
                default:
                    break;
            }
        }
        $o_json[ "moto_outbound_marketing"] = $o_outbound_marketing;
        
        if ( !is_null( $this->ib_outbound_telemarketing_is_conducted ) ) { $o_json[ "moto_outbound_telemarketing_is_conducted" ] =  $this->ib_outbound_telemarketing_is_conducted; }
        
        return $o_json;
    }
    
    public static function buildFromJSON( $vo_json ) {
        
        $o_moto = new MOTO();
        if ( array_key_exists( "moto_processing_method", $vo_json ) ) {
            $o_moto->setProcessingMethod( $vo_json[ "moto_processing_method" ] ); 
        }
        if ( array_key_exists( "moto_order_forms", $vo_json ) ) { $o_moto->setOrderForms( $vo_json[ "moto_order_forms" ] ); }
        if ( array_key_exists( "moto_software_retain", $vo_json ) ) { $o_moto->setSoftwareRetain( $vo_json[ "moto_software_retain" ] ); }
        if ( array_key_exists( "moto_outbound_marketing", $vo_json ) ) {
            $o_outbound_marketing = $vo_json[ "moto_outbound_marketing" ];
            for ( $n_index = 0, $n_size = count( $o_outbound_marketing ); $n_index < $n_size; $n_index++ ) {
                $o_moto->addOutboundMarketing( $o_outbound_marketing[ $n_index ] );
            }
        }
        if ( array_key_exists( "moto_outbound_telemarketing_is_conducted", $vo_json ) ) { $o_moto->setOutboundTelemarketingIsConducted( $vo_json[ "moto_outbound_telemarketing_is_conducted" ] ); }
        
        return $o_moto;
    }
    
}

?>
