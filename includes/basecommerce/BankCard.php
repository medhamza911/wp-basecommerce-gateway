<?php

include_once 'Address.php';
/**
 * Description of BankCard
 *
 * © Base Commerce
 */
class BankCard {
    
    static $XS_BC_STATUS_ACTIVE = "ACTIVE";
    static $XS_BC_STATUS_DELETED = "DELETED";
    static $XS_BC_STATUS_FAILED = "FAILED";
    
    private $is_name;
    private $is_number;
    private $is_alias;

    private $is_expiration_month;
    private $is_expiration_year;
    private $is_status;
    
    private $io_billing_address;

    private $is_token;
    
    private $io_creation_date;
    private $io_last_used_date;
    
    private $io_messages;
    
    private $is_cipher_pay_uuid;
    
    private $is_encrypted_track_data;
    private $is_track1_data;
    private $is_track2_data;
    private $in_payment_verification_bank_card_transaction_id;
    
    /**
     * 
     * Default Constructor.
     */
    function __construct() {
        $this->io_messages = array();
    }
    
    public function __get($property) {
        if (property_exists($this, $property)) {
            return $this->$property;
        }
    }

    public function __set($property, $value) {
        if (property_exists($this, $property)) {
            $this->$property = $value;
        }
        return $this;
    }
    
    public function getToken() {
        return $this->is_token;
    }

    public function setToken( $vs_token ) {
        $this->is_token = $vs_token;
    }
    
    public function getName() {
        return $this->is_name;
    }

    public function setName( $vs_name ) {
        $this->is_name = $vs_name;
    }
    
    public function getNumber() {
        return $this->is_number;
    }

    public function setNumber( $vs_number ) {
        $this->is_number = $vs_number;
    }
    
    public function getExpirationMonth() {
        return $this->is_expiration_month;
    }

    public function setExpirationMonth( $vs_expiration_month ) {
        $this->is_expiration_month = $vs_expiration_month;
    }
    
    public function getExpirationYear() {
        return $this->is_expiration_year;
    }

    public function setExpirationYear( $vs_expiration_year ) {
        $this->is_expiration_year = $vs_expiration_year;
    }
    
    public function getBillingAddress() {
        return $this->io_billing_address;
    }

    public function setBillingAddress(Address $vo_billing_address) {
        $this->io_billing_address = $vo_billing_address;
    }
    
    public function getCreationDate() {
        return $this->io_creation_date;
    }

    /**
     * sets the creation date
     * @param type $vo_creation_date the creation date
     */
    public function setCreationDate( $vo_creation_date ) {
        //if the string passed in is in format m/d/Y H:i:s else assuming its in format m-d-Y H:i:s
        if( PHP_VERSION < 5.3 ) {
            if( strpos($vo_creation_date, '/') !== FALSE ) {
                $this->io_creation_date = $this->date_create_from_format('m/d/Y H:i:s', $vo_creation_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_creation_date = $this->date_create_from_format('m-d-Y H:i:s', $vo_creation_date )->format('m/d/Y H:i:s');
            }
        } else {
            if( strpos($vo_creation_date, '/') !== FALSE ) {
                $this->io_creation_date = DateTime::createFromFormat('m/d/Y H:i:s', $vo_creation_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_creation_date = DateTime::createFromFormat('m-d-Y H:i:s', $vo_creation_date )->format('m/d/Y H:i:s');
            }
        }
        
    }
    
    public function getLastUsedDate() {
        return $this->io_last_used_date;
    }

    /**
     * sets the last used date
     * @param type $vo_last_used_date the last used date
     */
    public function setLastUsedDate( $vo_last_used_date) {
        //if the string passed in is in format m/d/Y H:i:s else assuming its in format m-d-Y H:i:s
        if( PHP_VERSION < 5.3 ) {
            if( strpos($vo_last_used_date, '/') !== FALSE ) {
                $this->io_last_used_date = $this->date_create_from_format('m/d/Y H:i:s', $vo_last_used_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_last_used_date = $this->date_create_from_format('m-d-Y H:i:s', $vo_last_used_date )->format('m/d/Y H:i:s');
            }
        } else {
            if( strpos($vo_last_used_date, '/') !== FALSE ) {
                $this->io_last_used_date = DateTime::createFromFormat('m/d/Y H:i:s', $vo_last_used_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_last_used_date = DateTime::createFromFormat('m-d-Y H:i:s', $vo_last_used_date )->format('m/d/Y H:i:s');
            }
        }
        
    }
    
    public function setStatus( $vs_status ) {
        $this->is_status = $vs_status;
    }

    public function getStatus() {
        return $this->is_status;
    } 
    
    public function isStatus( $vs_status ) {
        return $this->is_status == $vs_status;
    }
    
    public function getAlias() {
        return $this->is_alias;
    }

    public function setAlias( $vs_alias ) {
        $this->is_alias = $vs_alias;
    }
    
    public function getMessages() {
        return $this->io_messages;
    }
    
    public function addMessage( $vs_message ) {
        array_push( $this->io_messages, $vs_message );
    }
    
    /**
     * sets the cipher pay uuid 
     * @param type $vs_uuid the uuid
     */
    public function setCipherPayUUID( $vs_uuid ) {
        $this->is_cipher_pay_uuid = $vs_uuid;
    }
    
    /**
     * returns the cipher pay uuid
     * @return type string of the uuid
     */
    public function getCipherPayUUID() {
        return $this->is_cipher_pay_uuid;
    }
       
    /**
     * sets the Encrypted Track Data
     * @param vs_encrypted_track_data the Encrypted Track Data
     */
    public function setEncryptedTrackData( $vs_encrypted_track_data ) {
        $this->is_encrypted_track_data = $vs_encrypted_track_data;
    }
    
    /**
     * returns the Encrypted Track Data
     * @return the Encrypted Track Data
     */
    public function getEncryptedTrackData() {
        return  $this->is_encrypted_track_data;
    }
    
    /**
     * returns the Track Data1
     * @return the Track Data1
     */
    public function getTrack1Data() {
        return  $this->is_track1_data;
    }
    
    /**
     * sets the Track Data1
     * @param vs_track1_data the Track Data1
     */
    public function setTrack1Data( $vs_track1_data ) {
         $this->is_track1_data = $vs_track1_data;
    }
    
    /**
     * returns the Track Data2
     * @return the Track Data2
     */
    public function getTrack2Data() {
        return $this->is_track2_data;
    }
    
    /**
     * sets the Track Data2
     * @param vs_track2_data the Track Data1
     */
    public function setTrack2Data( $vs_track2_data ) {
        $this->is_track2_data = $vs_track2_data;
    }

    /**
     * Returns the BankCardTransaction ID of the transaction performed to authorize storing this payment method.
     * @return the BCT ID
     */
    public function getPaymentVerificationBankCardTransactionID() {
        return $this->in_payment_verification_bank_card_transaction_id;
    }
    
    public function setPaymentVerificationBankCardTransactionID( $vn_payment_verification_bank_card_transaction_id ) {
        $this->in_payment_verification_bank_card_transaction_id = $vn_payment_verification_bank_card_transaction_id;
    }
    
    /**
     * Creates a BankCard PHP object from the passed in JSON Object
     * 
     * @param type $o_data  The json representation of the object to be built.
     * @return A BankCard object with fields based on the input json object.
     */
    static function buildFromJSON( $o_data ) {
        
        $o_instance = new BankCard();
        
        if (array_key_exists( 'bank_card_name', $o_data) ) { $o_instance->setName( $o_data['bank_card_name'] ); }
        if (array_key_exists( 'bank_card_number', $o_data) ) { $o_instance->setNumber( $o_data['bank_card_number'] ); }
        if (array_key_exists( 'bank_card_token', $o_data) ) { $o_instance->setToken( $o_data['bank_card_token'] ); }
        if (array_key_exists( 'bank_card_expiration_month', $o_data) ) { $o_instance->setExpirationMonth( $o_data['bank_card_expiration_month'] ); }
        if (array_key_exists( 'bank_card_expiration_year', $o_data) ) { $o_instance->setExpirationYear( $o_data['bank_card_expiration_year'] ); }
        if (array_key_exists( 'bank_card_billing_address', $o_data) ) { $o_instance->setBillingAddress( Address::buildFromJSON( $o_data['bank_card_billing_address'] ) ); }
        if (array_key_exists( 'bank_card_creation_date_24hr', $o_data) ) { $o_instance->setCreationDate( date("m/d/Y H:i:s", strtotime( $o_data[ "bank_card_creation_date_24hr" ] ) ) ); }
        if (array_key_exists( 'bank_card_last_used_date_24hr', $o_data) ) { $o_instance->setLastUsedDate( date("m/d/Y H:i:s", strtotime( $o_data[ "bank_card_last_used_date_24hr" ] ) ) ); }
        
        if (array_key_exists( 'bank_card_status', $o_data ) ) {
            
            if( gettype( $o_data[ 'bank_card_status' ] ) === "array" ){
                
                $o_status = (array) $o_data[ 'bank_card_status' ];
                
                if ( array_key_exists( 'bank_card_status_name', $o_status ) ) {
                    
                    $o_instance->setStatus( $o_status[ 'bank_card_status_name' ] );
                }
                
            } else {
                
                $o_instance->setStatus( $o_data[ 'bank_card_status' ] );
            }
        }
        
        if ( array_key_exists( 'bank_card_deleted', $o_data ) ) { $o_instance->setStatus("DELETED"); }
        
        if ( array_key_exists( 'bank_card_alias', $o_data) ) { $o_instance->setAlias( $o_data['bank_card_alias'] ); }
        
        if ( array_key_exists( "bank_card_cipher_pay_uuid", $o_data ) ) {
            $o_instance->setCipherPayUUID( $o_data[ "bank_card_cipher_pay_uuid" ] );
        }
        
        if ( array_key_exists( 'bank_card_encrypted_track_data', $o_data ) ) { $o_instance->setEncryptedTrackData( $o_data['bank_card_encrypted_track_data'] ); }
        
        if ( array_key_exists( 'bank_card_track1_data', $o_data ) ) { $o_instance->setTrack1Data( $o_data['bank_card_track1_data'] ); }
        
        if ( array_key_exists( 'bank_card_track2_data', $o_data ) ) { $o_instance->setTrack2Data( $o_data['bank_card_track2_data'] ); }
        
        if ( array_key_exists( 'payment_verification_bank_card_transaction_id', $o_data ) ) { 
            $o_instance->setPaymentVerificationBankCardTransactionID( $o_data['payment_verification_bank_card_transaction_id'] );
        }
        
        return $o_instance;
    }
    
    /**
     * 
     * Returns the JSON representation of the bank card.
     * 
     * @return associated array : the json representation
     */
    function getJSON() {
        $o_array = array();
        if( !is_null($this->is_name ) ) {
            $o_array['bank_card_name'] = $this->is_name;
        }
        if( !is_null($this->is_number ) ) {
            $o_array['bank_card_number'] = $this->is_number;
        }
        if( !is_null($this->is_token ) ) {
          $o_array['bank_card_token'] = $this->is_token;
        }
        if( !is_null($this->is_expiration_month ) ) {
            $o_array['bank_card_expiration_month'] = $this->is_expiration_month;
        }
        if( !is_null($this->is_expiration_year ) ) {
            $o_array['bank_card_expiration_year'] = $this->is_expiration_year;
        }
        if( !is_null($this->io_creation_date ) ) {
            $o_array['bank_card_creation_date'] = $this->io_creation_date;
        }
        if( !is_null($this->io_last_used_date ) ) {
            $o_array['bank_card_last_used_date'] = $this->io_last_used_date;
        }
        if( !is_null($this->io_billing_address) ) {
            $o_array['bank_card_billing_address'] = $this->getBillingAddress()->getJSON();
        }
        if( !is_null($this->is_alias ) ) {
            $o_array['bank_card_alias'] = $this->is_alias;
        }
        if( !is_null($this->is_status ) ) {
            $o_array['bank_card_status'] = $this->is_status;
        }
        
        if( !is_null($this->is_encrypted_track_data ) ) {
            $o_array['bank_card_encrypted_track_data'] = $this->is_encrypted_track_data;
        }
        if( !is_null($this->is_track1_data ) ) {
            $o_array['bank_card_track1_data'] = $this->is_track1_data;
        }
        if( !is_null($this->is_track2_data ) ) {
            $o_array['bank_card_track2_data'] = $this->is_track2_data;
        }
        
        if( !is_null( $this->io_messages ) ){
            
            $o_array['messages'] =  $this->io_messages;         
        }
           
        if ( !is_null( $this->is_cipher_pay_uuid ) ) { 
            $o_array[ "bank_card_cipher_pay_uuid" ] = $this->is_cipher_pay_uuid;
        }
        
        if ( !is_null( $this->in_payment_verification_bank_card_transaction_id ) ) {
            $o_array[ "payment_verification_bank_card_transaction_id" ] = $this->in_payment_verification_bank_card_transaction_id;
        }

        return json_encode( $o_array );
    }
    
    function date_create_from_format( $dformat, $dvalue ) {

        $schedule = $dvalue;
        $schedule_format = str_replace(array('Y','m','d', 'H', 'i','a'),array('%Y','%m','%d', '%I', '%M', '%p' ) ,$dformat);
        // %Y, %m and %d correspond to date()'s Y m and d.
        // %I corresponds to H, %M to i and %p to a
        $ugly = strptime($schedule, $schedule_format);
        $ymd = sprintf(
            // This is a format string that takes six total decimal
            // arguments, then left-pads them with zeros to either
            // 4 or 2 characters, as needed
            '%04d-%02d-%02d %02d:%02d:%02d',
            $ugly['tm_year'] + 1900,  // This will be "111", so we need to add 1900.
            $ugly['tm_mon'] + 1,      // This will be the month minus one, so we add one.
            $ugly['tm_mday'], 
            $ugly['tm_hour'], 
            $ugly['tm_min'], 
            $ugly['tm_sec']
        );
        $new_schedule = new DateTime($ymd);

       return $new_schedule;
    }
    
}

?>