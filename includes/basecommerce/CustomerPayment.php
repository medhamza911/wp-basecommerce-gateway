<?php

/**
 * Entity housing attributes of IVR customer payment
 */
class CustomerPayment {
    
    private $is_customer_id;
    private $is_source_did;
    private $is_destination_did;
    private $is_session_id;
    
    private $id_payment_amount;
    private $in_bank_account_transaction_id;
    private $in_bank_card_transaction_id;
    
    private $is_customer_input1;
    private $is_customer_input2;
    private $is_customer_input3;
    private $is_customer_input4;
    private $is_customer_input5;
    private $is_customer_input6;
    private $is_customer_input7;
    private $is_customer_input8;
    private $is_customer_input9;
    private $is_customer_input10;
    
    /**
     * Default constructor
     */
    function __construct() {
        
    }
    
    /**
     * Return the value of customer ID
     * 
     * @return the value of customer ID
     */
    function getCustomerID() {
        return $this->is_customer_id;
    }
    
    /**
     * Sets the value of customer ID
     * 
     * @param $vs_customer_id new value of customer ID
     */
    function setCustomerID( $vs_customer_id ) {
        $this->is_customer_id = $vs_customer_id;
    }
    
    /**
     * Return the value of source DID
     * 
     * @return the value of source DID
     */
    function getSourceDID() {
        return $this->is_source_did;
    }
    
    /**
     * Sets the value of source DID
     * 
     * @param $vs_source_did new value of source DID
     */
    function setSourceDID( $vs_source_did ) {
        $this->is_source_did = $vs_source_did;
    }
    
    /**
     * Return the value of destination DID
     * 
     * @return the value of destination DID
     */
    function getDestinationDID() {
        return $this->is_destination_did;
    }
    
    /**
     * Sets the value of destination DID
     * 
     * @param $vs_destination_did new value of destination DID
     */
    function setDestinationDID( $vs_destination_did ) {
        $this->is_destination_did = $vs_destination_did;
    }
    
    /**
     * Return the value of payment amount
     * 
     * @return the value of payment amount
     */
    function getPaymentAmount() {
        return $this->id_payment_amount;
    }
    
    /**
     * Sets the value of payment amount
     * 
     * @param $vd_payment_amount new value of payment amount
     */
    function setPaymentAmount( $vd_payment_amount ) {
        $this->id_payment_amount = $vd_payment_amount;
    }
    
    /**
     * Return the value of bank card transaction ID
     * 
     * @return the value of bank card transaction ID
     */
    function getBankCardTransactionID() {
        return $this->in_bank_card_transaction_id;
    }
    
    /**
     * Sets the value of bank card transaction ID
     * 
     * @param $vn_bank_card_transaction_id value of bank card transaction ID
     */
    function setBankCardTransactionID( $vn_bank_card_transaction_id ) {
        $this->in_bank_card_transaction_id = $vn_bank_card_transaction_id;
    }
    
    /**
     * Return the value of bank account transaction ID
     * 
     * @return the value of bank account transaction ID
     */
    function getBankAccountTransactionID() {
        return $this->in_bank_account_transaction_id;
    }
    
    /**
     * Sets the value of bank account transaction ID
     * 
     * @param vn_bank_account_transaction_id value of bank account transaction ID
     */
    function setBankAccountTransactionID( $vn_bank_account_transaction_id ) {
        $this->in_bank_account_transaction_id = $vn_bank_account_transaction_id;
    }
    
    /**
     * Return the value of session ID
     * 
     * @return the value of session ID
     */
    function getSessionID() {
        return $this->is_session_id;
    }
    
    /**
     * Sets the value of session ID
     * 
     * @param vs_session_id value of session ID
     */
    function setSessionID( $vs_session_id ) {
        $this->is_session_id = $vs_session_id;
    }
    
    /**
     * Sets the customer input 1
     * 
     * @param $vs_customer_input1 customer input 1
     */
    function setCustomerInput1( $vs_customer_input1 ) {
        $this->is_customer_input1 = $vs_customer_input1;
    } 
    
    /**
     * Returns the customer input 1
     * 
     * @return the customer input 1
     */
    function getCustomerInput1() {
        return $this->is_customer_input1;
    }
    
    /**
     * Sets the customer input 2
     * 
     * @param $vs_customer_input2 customer input 2
     */
    function setCustomerInput2( $vs_customer_input2 ) {
        $this->is_customer_input2 = $vs_customer_input2;
    }
    
    /**
     * Returns the customer input 2
     * 
     * @return the customer input 2
     */
    function getCustomerInput2() {
        return $this->is_customer_input2;
    }
    
    /**
     * Sets the customer input 3
     * 
     * @param $vs_customer_input3 customer input 3
     */
    function setCustomerInput3( $vs_customer_input3 ) {
        $this->is_customer_input3 = $vs_customer_input3;
    }
    
    /**
     * Returns the customer input 3
     * 
     * @return the customer input 3
     */
    function getCustomerInput3() {
        return $this->is_customer_input3;
    }
    
    /**
     * Sets the customer input 4
     * 
     * @param $vs_customer_input4 customer input 4
     */
    function setCustomerInput4( $vs_customer_input4 ) {
        $this->is_customer_input4 = $vs_customer_input4;
    }
    
    /**
     * Returns the customer input 4
     * 
     * @return the customer input 4
     */
    function getCustomerInput4() {
        return $this->is_customer_input4;
    }
    
    /**
     * Sets the customer input 5
     * 
     * @param $vs_customer_input5 customer input 5
     */
    function setCustomerInput5( $vs_customer_input5 ) {
        $this->is_customer_input5 = $vs_customer_input5;
    }
    
    /**
     * Returns the customer input 5
     * 
     * @return the customer input 5
     */
    function getCustomerInput5() {
        return $this->is_customer_input5;
    }
    
    /**
     * Sets the customer input 6
     * 
     * @param $vs_customer_input6 customer input 6
     */
    function setCustomerInput6( $vs_customer_input6 ) {
        $this->is_customer_input6 = $vs_customer_input6;
    }
    
    /**
     * Returns the customer input 6
     * 
     * @return the customer input 6
     */
    function getCustomerInput6() {
        return $this->is_customer_input6;
    }
    
    /**
     * Sets the customer input 7
     * 
     * @param $vs_customer_input7 customer input 7
     */
    function setCustomerInput7( $vs_customer_input7 ) {
        $this->is_customer_input7 = $vs_customer_input7;
    }
    
    /**
     * Returns the customer input 7
     * 
     * @return the customer input 7
     */
    function getCustomerInput7() {
        return $this->is_customer_input7;
    }
    
    /**
     * Sets the customer input 8
     * 
     * @param $vs_customer_input8 customer input 8
     */
    function setCustomerInput8( $vs_customer_input8 ) {
        $this->is_customer_input8 = $vs_customer_input8;
    }
    
    /**
     * Returns the customer input 8
     * 
     * @return the customer input 8
     */
    function getCustomerInput8() {
        return $this->is_customer_input8;
    }
    
    /**
     * Sets the customer input 9
     * 
     * @param $vs_customer_input9 customer input 9
     */
    function setCustomerInput9( $vs_customer_input9 ) {
        $this->is_customer_input9 = $vs_customer_input9;
    }
    
    /**
     * Returns the customer input 9
     * 
     * @return the customer input 9
     */
    function getCustomerInput9() {
        return $this->is_customer_input9;
    }
    
    /**
     * Sets the customer input 10
     * 
     * @param $vs_customer_input10 customer input 10
     */
    function setCustomerInput10( $vs_customer_input10 ) {
        $this->is_customer_input10 = $vs_customer_input10;
    }
    
    /**
     * Returns the customer input 10
     * 
     * @return the customer input 10
     */
    function getCustomerInput10() {
        return $this->is_customer_input10;
    }
    
    /**
     * Returns the JSON representation of this Customer Payment.
     * 
     * @return associated array : the json representation
     */
    function getJSON() {
        $o_json = array();
        
        if( !is_null( $this->is_customer_id ) ) {
            $o_json[ 'customer_payment_customer_id' ] = $this->is_customer_id;
        }
        
        if( !is_null( $this->is_source_did ) ) {
            $o_json[ 'customer_payment_source_did' ] = $this->is_source_did;
        }
        
        if( !is_null( $this->is_destination_did ) ) {
            $o_json[ 'customer_payment_destination_did' ] = $this->is_destination_did;
        }
        
        if( !is_null( $this->id_payment_amount ) ) {
            $o_json[ 'customer_payment_payment_amount' ] = $this->id_payment_amount;
        }
        
        if( !is_null( $this->in_bank_card_transaction_id ) ) {
            $o_json[ 'bank_card_transaction_id' ] = $this->in_bank_card_transaction_id;
        }
        
        if( !is_null( $this->in_bank_account_transaction_id ) ) {
            $o_json[ 'bank_account_transaction_id' ] = $this->in_bank_account_transaction_id;
        }
        
        if( !is_null( $this->is_session_id ) ) {
            $o_json[ 'customer_payment_session_id' ] = $this->is_session_id;
        }
        
        if( !is_null( $this->is_customer_input1 ) ) {
            $o_json[ 'customer_payment_customer_input1' ] = $this->is_customer_input1;
        }
        
        if( !is_null( $this->is_customer_input2 ) ) {
            $o_json[ 'customer_payment_customer_input2' ] = $this->is_customer_input2;
        }
        
        if( !is_null( $this->is_customer_input3 ) ) {
            $o_json[ 'customer_payment_customer_input3' ] = $this->is_customer_input3;
        }
        
        if( !is_null( $this->is_customer_input4 ) ) {
            $o_json[ 'customer_payment_customer_input4' ] = $this->is_customer_input4;
        }
        
        if( !is_null( $this->is_customer_input5 ) ) {
            $o_json[ 'customer_payment_customer_input5' ] = $this->is_customer_input5;
        }
        
        if( !is_null( $this->is_customer_input6 ) ) {
            $o_json[ 'customer_payment_customer_input6' ] = $this->is_customer_input6;
        }
        
        if( !is_null( $this->is_customer_input7 ) ) {
            $o_json[ 'customer_payment_customer_input7' ] = $this->is_customer_input7;
        }
        
        if( !is_null( $this->is_customer_input8 ) ) {
            $o_json[ 'customer_payment_customer_input8' ] = $this->is_customer_input8;
        }
        
        if( !is_null( $this->is_customer_input9 ) ) {
            $o_json[ 'customer_payment_customer_input9' ] = $this->is_customer_input9;
        }
        
        if( !is_null( $this->is_customer_input10 ) ) {
            $o_json[ 'customer_payment_customer_input10' ] = $this->is_customer_input10;
        }
        
        return json_encode( $o_json );
    }
    
    /**
     * Constructs and returns an Customer Payment object from a given JSONObject.
     * 
     * @param o_json    json containing the CustomerPayment type
     * @return     the newly created CustomerPayment
     */
    static function buildFromJSON( $vo_json ) {
        $o_cp = new CustomerPayment();
        
        if( array_key_exists( 'customer_payment_customer_id', $vo_json ) ) {
            $o_cp->setCustomerID( $vo_json[ 'customer_payment_customer_id' ] );
        }
        
        if( array_key_exists( 'customer_payment_source_did', $vo_json ) ) {
            $o_cp->setSourceDID( $vo_json[ 'customer_payment_source_did' ] );
        }
        
        if( array_key_exists( 'customer_payment_destination_did', $vo_json ) ) {
            $o_cp->setDestinationDID( $vo_json[ 'customer_payment_destination_did' ] );
        }
        
        if( array_key_exists( 'customer_payment_payment_amount', $vo_json ) ) {
            $o_cp->setPaymentAmount( $vo_json[ 'customer_payment_payment_amount' ] );
        }
        
        if( array_key_exists( 'bank_card_transaction_id', $vo_json ) ) {
            $o_cp->setBankCardTransactionID( $vo_json[ 'bank_card_transaction_id' ] );
        }
        
        if( array_key_exists( 'bank_account_transaction_id', $vo_json ) ) {
            $o_cp->setBankAccountTransactionID( $vo_json[ 'bank_account_transaction_id' ] );
        }
        
        if( array_key_exists( 'customer_payment_session_id', $vo_json ) ) {
            $o_cp->setSessionID( $vo_json[ 'customer_payment_session_id' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input1', $vo_json ) ) {
            $o_cp->setCustomerInput1( $vo_json[ 'customer_payment_customer_input1' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input2', $vo_json ) ) {
            $o_cp->setCustomerInput2( $vo_json[ 'customer_payment_customer_input2' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input3', $vo_json ) ) {
            $o_cp->setCustomerInput3( $vo_json[ 'customer_payment_customer_input3' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input4', $vo_json ) ) {
            $o_cp->setCustomerInput4( $vo_json[ 'customer_payment_customer_input4' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input5', $vo_json ) ) {
            $o_cp->setCustomerInput5( $vo_json[ 'customer_payment_customer_input5' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input6', $vo_json ) ) {
            $o_cp->setCustomerInput6( $vo_json[ 'customer_payment_customer_input6' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input7', $vo_json ) ) {
            $o_cp->setCustomerInput7( $vo_json[ 'customer_payment_customer_input7' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input8', $vo_json ) ) {
            $o_cp->setCustomerInput8( $vo_json[ 'customer_payment_customer_input8' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input9', $vo_json ) ) {
            $o_cp->setCustomerInput9( $vo_json[ 'customer_payment_customer_input9' ] );
        }
        
        if( array_key_exists( 'customer_payment_customer_input10', $vo_json ) ) {
            $o_cp->setCustomerInput10( $vo_json[ 'customer_payment_customer_input10' ] );
        }
        
        return $o_cp;
    }
}
