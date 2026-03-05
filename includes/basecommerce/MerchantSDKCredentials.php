<?php

/**
 * A container class encapsulating the SDK credentials and other necessary fields of a new Merchant, that need to be pushed to a Partner.
 */
class MerchantSDKCredentials {
    
    private $is_merchant_legal_name;
    private $is_merchant_dba_name;
    private $is_sdk_username;
    private $is_sdk_password;
    private $is_sdk_key;
    private $in_merchant_application_id;
    private $is_merchant_application_p2_account_id;
    
    public function getMerchantLegalName() {
        return $this->is_merchant_legal_name;
    }
    
    public function setMerchantLegalName( $vs_merchant_legal_name ) {
        $this->is_merchant_legal_name = $vs_merchant_legal_name;
    }
    
    public function getMerchantDBAName() {
        return $this->is_merchant_dba_name;
    }
    
    public function setMerchantDBAName( $vs_merchant_dba_name ) {
        $this->is_merchant_dba_name = $vs_merchant_dba_name;
    }
    
    public function getSDKUsername() {
        return $this->is_sdk_username;
    }
    
    public function setSDKUsername( $vs_sdk_username ) {
        $this->is_sdk_username = $vs_sdk_username;
    }
    
    public function getSDKPassword() {
        return $this->is_sdk_password;
    }
    
    public function setSDKPassword( $vs_sdk_password ) {
        $this->is_sdk_password = $vs_sdk_password;
    }
    
    public function getSDKKey() {
        return $this->is_sdk_key;
    }
    
    public function setSDKKey( $vs_sdk_key ) {
        $this->is_sdk_key = $vs_sdk_key;
    }
    
    public function getMerchantApplicationId() {
        return $this->in_merchant_application_id;
    }
    
    public function setMerchantApplicationId( $vn_merchant_application_id ) {
        $this->in_merchant_application_id = $vn_merchant_application_id;
    }
    
    public function getMerchantApplicationP2AccountId() {
        return $this->is_merchant_application_p2_account_id;
    }
    
    public function setMerchantApplicationP2AccountId( $vs_merchant_application_p2_account_id ) {
        $this->is_merchant_application_p2_account_id = $vs_merchant_application_p2_account_id;
    }
    
    /**
     * Builds a MerchantSDKCredentials object from the parameters of a given JSON array.
     * @param $vo_json the array representation of JSON
     * @return the created MerchantSDKCredentials object
     */
    static function buildFromJSON( $vo_json ) {
        
        $o_return = new MerchantSDKCredentials();
        
        if ( array_key_exists( "merchant_legal_name", $vo_json ) ) {
            $o_return->setMerchantLegalName( $vo_json[ "merchant_legal_name" ] );
        }
        
        if ( array_key_exists( "merchant_dba_name", $vo_json ) ) {
            $o_return->setMerchantDBAName( $vo_json[ "merchant_dba_name" ] );
        }
        
        if ( array_key_exists( "sdk_username", $vo_json ) ) {
            $o_return->setSDKUsername( $vo_json[ "sdk_username" ] );
        }
        
        if ( array_key_exists( "sdk_password", $vo_json ) ) {
            $o_return->setSDKPassword( $vo_json[ "sdk_password" ] );
        }
        
        if ( array_key_exists( "sdk_key", $vo_json ) ) {
            $o_return->setSDKKey( $vo_json[ "sdk_key" ] );
        }
        
        if ( array_key_exists( "merchant_application_id", $vo_json ) ) {
            $o_return->setMerchantApplicationId( $vo_json[ "merchant_application_id" ] );
        }
        
        if ( array_key_exists( "merchant_application_p2_account_id", $vo_json ) ) {
            $o_return->setMerchantApplicationP2AccountId( $vo_json[ "merchant_application_p2_account_id" ] );
        }
        
        return $o_return;
        
    }
    
    /**
     * Returns a JSON-like representation of this MerchantSDKCredentials object.
     * @return the JSON array
     */
    public function getJSON() {
        
        $o_json = array();
        
        if ( !is_null( $this->is_merchant_legal_name ) ) {
            $o_json[ "merchant_legal_name" ] = $this->is_merchant_legal_name;
        }
        
        if ( !is_null( $this->is_merchant_dba_name ) ) {
            $o_json[ "merchant_dba_name" ] = $this->is_merchant_dba_name;
        }
        
        if ( !is_null( $this->is_sdk_username ) ) {
            $o_json[ "sdk_username" ] = $this->is_sdk_username;
        }
        
        if ( !is_null( $this->is_sdk_password ) ) {
            $o_json[ "sdk_password" ] = $this->is_sdk_password;
        }
        
        if ( !is_null( $this->is_sdk_key ) ) {
            $o_json[ "sdk_key" ] = $this->is_sdk_key;
        }
        
        if ( !is_null( $this->in_merchant_application_id ) ) {
            $o_json[ "merchant_application_id" ] = $this->in_merchant_application_id;
        }
        
        if ( !is_null( $this->is_merchant_application_p2_account_id ) ) {
            $o_json[ "merchant_application_p2_account_id" ] = $this->is_merchant_application_p2_account_id;
        }
        
        return json_encode( $o_json );
        
    }
    
}
