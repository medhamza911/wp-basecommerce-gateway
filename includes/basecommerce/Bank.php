<?php

/**
 * Description of Bank
 */
class Bank {
    
    private $is_name;
    private $is_routing_number;
    private $ib_valid_routing_number;
    private $io_messages;
    
    function __construct() {
        $this->io_messages = array();
    }
    
    /**
     * Sets the bank name
     * @param $vs_name the bank name
     */
    public function setName( $vs_name ) {
        $this->is_name = $vs_name;
    }
    
    /**
     * Return the bank name
     * @return the bank name
     */
    public function getName() {
        return $this->is_name;
    }
    
    /**
     * Set the routing number
     * @param $vs_routing_number the routing number
     */
    public function setRoutingNumber( $vs_routing_number ) {
        $this->is_routing_number = $vs_routing_number;
    }
    
    /**
     * Return the routing number
     * @return the routing number
     */
    public function getRoutingNumber() {
        return $this->is_routing_number;
    }
    
    /**
     * Set if the routing number is valid
     * @param $vb_valid_routing_number true if the routing number is valid, otherwise false
     */
    public function setValidRoutingNumber( $vb_valid_routing_number ) {
        $this->ib_valid_routing_number = $vb_valid_routing_number;
    }
    
    /**
     * Return if the routing number is valid
     * @return true if the routing number is valid, otherwise false
     */
    public function isValidRoutingNumber() {
        return $this->ib_valid_routing_number;
    }
    
    /**
     * Adds an error message
     * @param $vs_message the error message
     */
    public function addMessage( $vs_message ) {
        array_push( $this->io_messages, $vs_message );
    }
    
    /**
     * Return the error messages array
     * @return the error messages
     */
    public function getMessages() {
        return $this->io_messages;
    }
    
    /**
     * Builds a Bank object from the given JSON
     * 
     * @param $vo_json the JSON representation of the Bank
     * @return the created Bank object
     */
    static function buildFromJSON( $vo_json ) {
        
        $o_bank = new Bank();
        
        if( array_key_exists( "bank_name", $vo_json ) ) {
            $o_bank->setName( $vo_json[ "bank_name" ] );
        }
        
        if( array_key_exists( "bank_routing_number", $vo_json ) ) {
            $o_bank->setRoutingNumber( $vo_json[ "bank_routing_number" ] );
        }
        
        if( array_key_exists( "bank_valid_routing_number", $vo_json ) ) {
            $o_bank->setValidRoutingNumber( $vo_json[ "bank_valid_routing_number" ] );
        }
        
        if( array_key_exists( "messages", $vo_json ) && !is_null( $vo_json[ 'messages' ] ) ) {
            
            foreach( $vo_json[ "messages" ] as $s_key => $s_msg ) {
                $o_bank->addMessage( $s_msg );
            }
            
        }
        
        return $o_bank;   
        
    }
        
    /**
     * Returns the JSON representation of the Bank
     * 
     * @return JSON object of the Bank
     */
    public function getJSON() {
        
        $o_json = array();
        
        if( !is_null( $this->is_name ) ) {
            $o_json[ "bank_name" ] = $this->is_name;
        }
        
        if( !is_null( $this->is_routing_number ) ) {
            $o_json[ "bank_routing_number" ] = $this->is_routing_number;
        }
        
        if( !is_null( $this->ib_valid_routing_number ) ) {
            $o_json[ "bank_valid_routing_number" ] = $this->ib_valid_routing_number;
        }
        
        if( !is_null( $this->io_messages ) ) {
            $o_json[ "messages" ] = $this->io_messages;         
        }
                 
        return json_encode( $o_json );
        
    }
    
}

?>