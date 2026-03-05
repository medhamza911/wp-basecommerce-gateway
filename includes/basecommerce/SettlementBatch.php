<?php

/**
 * Description of SettlementBatch
 *
 */
class SettlementBatch {
    
    private $id_bat_credit_amount;
    private $in_bat_credit_count;
    private $id_bat_debit_amount;
    private $in_bat_debit_count;
    private $in_bat_batch_id;
    
    private $id_bct_sale_amount;
    private $in_bct_sale_count;
    private $id_bct_credit_amount;
    private $in_bct_credit_count;
    private $in_bct_batch_id;
    
    private $io_bat_ids;
    private $io_bct_ids;
    private $io_bank_card_transaction_settlement_batch_funding_date;
    private $io_bank_account_transaction_settlement_batch_funding_date;
    private $io_bank_card_transaction_settlement_batch_settlement_date;
    private $io_bank_account_transaction_settlement_batch_settlement_date;
    
    public function __construct() {
        $this->io_bat_ids = array();
        $this->io_bct_ids = array();
    }
    
    public function setBATCreditAmount( $vd_bat_credit_amount ) { $this->id_bat_credit_amount = $vd_bat_credit_amount; }    
    public function getBATCreditAmount() { return $this->id_bat_credit_amount; }
    
    public function setBATCreditCount( $vn_bat_credit_count ) { $this->in_bat_credit_count = $vn_bat_credit_count; }
    public function getBATCreditCount() { return $this->in_bat_credit_count; }
    
    public function setBATDebitAmount( $vd_bat_debit_amount ) { $this->id_bat_debit_amount = $vd_bat_debit_amount; }
    public function getBATDebitAmount() { return $this->id_bat_debit_amount; }
    
    public function setBATDebitCount( $vn_bat_debit_count ) { $this->in_bat_debit_count = $vn_bat_debit_count; }
    public function getBATDebitCount() { return $this->in_bat_debit_count; }
    
	public function setBankAccountTransactionSettlementBatchID( $vn_bat_batch_id ) { $this->in_bat_batch_id = $vn_bat_batch_id; }
    public function getBankAccountTransactionSettlementBatchID() { return $this->in_bat_batch_id; }
    
    public function setBCTSaleAmount( $vd_bct_sale_amount ) { $this->id_bct_sale_amount = $vd_bct_sale_amount; }
    public function getBCTSaleAmount() { return $this->id_bct_sale_amount; }
    
    public function setBCTSaleCount( $vn_bct_sale_count ) { $this->in_bct_sale_count = $vn_bct_sale_count; }
    public function getBCTSaleCount() { return $this->in_bct_sale_count; }
    
    public function setBCTCreditAmount( $vd_bct_credit_amount ) { $this->id_bct_credit_amount = $vd_bct_credit_amount; }
    public function getBCTCreditAmount() { return $this->id_bct_credit_amount; }
    
    public function setBCTCreditCount( $vn_bct_credit_count ) { $this->in_bct_credit_count = $vn_bct_credit_count; }
    public function getBCTCreditCount() { return $this->in_bct_credit_count; }
    
    public function setBankCardTransactionSettlementBatchID( $vn_bct_batch_id ) { $this->in_bct_batch_id = $vn_bct_batch_id; }
    public function getBankCardTransactionSettlementBatchID() { return $this->in_bct_batch_id; }
    
    public function addBankAccountTransactionID( $vn_id ) { array_push( $this->io_bat_ids, $vn_id ); }
    public function getBankAccountTransactionIDs() { return $this->io_bat_ids; }
    
    public function addBankCardTransactionID( $vn_id ) { array_push( $this->io_bct_ids, $vn_id ); }
    public function getBankCardTransactionIDs() { return $this->io_bct_ids; }
    
    /**
     * 
     * Sets the bank card transaction settlement batch settlement date
     * 
     * @param $vo_bct_settlement_batch_settlement_date the settlement batch settlement date that it will be set to
     */
    public function setBankCardTransactionSettlementBatchSettlementDate($vo_bct_settlement_batch_settlement_date ) {
        
        //if the string passed in is in format m/d/Y H:i:s else assuming its in format m-d-Y H:i:s
       if( PHP_VERSION < 5.3 ) {
            if( strpos($vo_bct_settlement_batch_settlement_date, '/') !== FALSE ) {
                $this->io_bank_card_transaction_settlement_batch_settlement_date = $this->date_create_from_format('m/d/Y H:i:s', $vo_bct_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_card_transaction_settlement_batch_settlement_date = $this->date_create_from_format('m-d-Y H:i:s', $vo_bct_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            }
        } else {
            if( strpos($vo_bct_settlement_batch_settlement_date, '/') !== FALSE ) {
                $this->io_bank_card_transaction_settlement_batch_settlement_date = DateTime::createFromFormat('m/d/Y H:i:s', $vo_bct_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_card_transaction_settlement_batch_settlement_date = DateTime::createFromFormat('m-d-Y H:i:s', $vo_bct_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            }
        } 
        
    }
    
    /**
     * 
     * Returns the settlement date
     * 
     * @return The bank card transaction settlement batch settlement date
     */
    public function getBankCardTransactionSettlementBatchSettlementDate() { return $this->io_bank_card_transaction_settlement_batch_settlement_date; }
    
     /**
     * 
     * Sets the funding date
     * 
     * @param $vo_funding_date the funding date that it will be set to
     */
    public function setFundingDate( $vo_funding_date ) {
        //if the string passed in is in format m/d/Y H:i:s else assuming its in format m-d-Y H:i:s
        if( PHP_VERSION < 5.3 ) {
            if( strpos($vo_funding_date, '/') !== FALSE ) {
                $this->io_bank_card_transaction_settlement_batch_funding_date = $this->date_create_from_format('m/d/Y H:i:s', $vo_funding_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_card_transaction_settlement_batch_funding_date = $this->date_create_from_format('m-d-Y H:i:s', $vo_funding_date )->format('m/d/Y H:i:s');
            }
        } else {
            if( strpos($vo_funding_date, '/') !== FALSE ) {
                $this->io_bank_card_transaction_settlement_batch_funding_date = DateTime::createFromFormat('m/d/Y H:i:s', $vo_funding_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_card_transaction_settlement_batch_funding_date = DateTime::createFromFormat('m-d-Y H:i:s', $vo_funding_date )->format('m/d/Y H:i:s');
            }
        }        
    }
    
    /**
     * 
     * Returns the funding date
     * 
     * @return The transactions settlement batch funding date
     */
    public function getFundingDate() { return $this->io_bank_card_transaction_settlement_batch_funding_date; }
    
    /**
     * 
     * Sets the bank account transaction settlement batch settlement date
     * 
     * @param $vo_bat_settlement_batch_settlement_date the settlement batch settlement date that it will be set to
     */
    public function setBankAccountTransactionSettlementBatchSettlementDate($vo_bat_settlement_batch_settlement_date ) {
        
        //if the string passed in is in format m/d/Y H:i:s else assuming its in format m-d-Y H:i:s
       if( PHP_VERSION < 5.3 ) {
            if( strpos($vo_bat_settlement_batch_settlement_date, '/') !== FALSE ) {
                $this->io_bank_account_transaction_settlement_batch_settlement_date = $this->date_create_from_format('m/d/Y H:i:s', $vo_bat_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_account_transaction_settlement_batch_settlement_date = $this->date_create_from_format('m-d-Y H:i:s', $vo_bat_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            }
        } else {
            if( strpos($vo_bat_settlement_batch_settlement_date, '/') !== FALSE ) {
                $this->io_bank_account_transaction_settlement_batch_settlement_date = DateTime::createFromFormat('m/d/Y H:i:s', $vo_bat_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            } else {
                $this->io_bank_account_transaction_settlement_batch_settlement_date = DateTime::createFromFormat('m-d-Y H:i:s', $vo_bat_settlement_batch_settlement_date )->format('m/d/Y H:i:s');
            }
        } 
        
    }
    
    /**
     * 
     * Returns the settlement date
     * 
     * @return The bank account transaction settlement batch settlement date
     */
    public function getBankAccountTransactionSettlementBatchSettlementDate() { return $this->io_bank_account_transaction_settlement_batch_settlement_date; }


    
    
    public static function buildFromJSON( $vo_json ) {
        
        $o_settlement_batch = new SettlementBatch();
        
        if ( array_key_exists( "settlement_batch_bank_account_transaction_credit_amount", $vo_json ) ) { $o_settlement_batch->setBATCreditAmount( $vo_json[ "settlement_batch_bank_account_transaction_credit_amount" ] ); }
        if ( array_key_exists( "settlement_batch_bank_account_transaction_credit_count", $vo_json ) ) { $o_settlement_batch->setBATCreditCount( $vo_json[ "settlement_batch_bank_account_transaction_credit_count" ] ); }
        if ( array_key_exists( "settlement_batch_bank_account_transaction_debit_amount", $vo_json ) ) { $o_settlement_batch->setBATDebitAmount( $vo_json[ "settlement_batch_bank_account_transaction_debit_amount" ] ); }
        if ( array_key_exists( "settlement_batch_bank_account_transaction_debit_count", $vo_json ) ) { $o_settlement_batch->setBATDebitCount( $vo_json[ "settlement_batch_bank_account_transaction_debit_count" ] ); }
        if ( array_key_exists( "settlement_batch_bank_account_transaction_batch_id", $vo_json ) ) { $o_settlement_batch->setBankAccountTransactionSettlementBatchID( $vo_json[ "settlement_batch_bank_account_transaction_batch_id" ] ); }

        if ( array_key_exists( "settlement_batch_bank_card_transaction_sale_amount", $vo_json ) ) { $o_settlement_batch->setBCTSaleAmount( $vo_json[ "settlement_batch_bank_card_transaction_sale_amount" ] ); }
        if ( array_key_exists( "settlement_batch_bank_card_transaction_sale_count", $vo_json ) ) { $o_settlement_batch->setBCTSaleCount( $vo_json[ "settlement_batch_bank_card_transaction_sale_count" ] ); }
        if ( array_key_exists( "settlement_batch_bank_card_transaction_credit_amount", $vo_json ) ) { $o_settlement_batch->setBCTCreditAmount( $vo_json[ "settlement_batch_bank_card_transaction_credit_amount" ] ); }
        if ( array_key_exists( "settlement_batch_bank_card_transaction_credit_count", $vo_json ) ) { $o_settlement_batch->setBCTCreditCount( $vo_json[ "settlement_batch_bank_card_transaction_credit_count" ] ); }
        if ( array_key_exists( "settlement_batch_bank_card_transaction_batch_id", $vo_json ) ) { $o_settlement_batch->setBankCardTransactionSettlementBatchID( $vo_json[ "settlement_batch_bank_card_transaction_batch_id" ] ); }
        
        if ( array_key_exists( "settlement_batch_bank_account_transaction_ids", $vo_json ) ) { 
            $o_temp_bat_array = array( $vo_json[ "settlement_batch_bank_account_transaction_ids" ] );
            foreach( $o_temp_bat_array as $vn_bat_id ) {
                $o_settlement_batch->addBankAccountTransactionID($vn_bat_id);
            }                        
        }
        if ( array_key_exists( "settlement_batch_bank_card_transaction_ids", $vo_json ) ) { 
            $o_temp_bct_array = array( $vo_json[ "settlement_batch_bank_card_transaction_ids" ] );
            foreach( $o_temp_bct_array as $vn_bct_id ) {
                $o_settlement_batch->addBankCardTransactionID($vn_bct_id);
            }            
        }
        
         if (array_key_exists( 'settlement_batch_bank_card_transaction_funding_date', $vo_json) ) { $o_settlement_batch->setFundingDate( date("m/d/Y H:i:s", strtotime( $vo_json['settlement_batch_bank_card_transaction_funding_date'] ) ) ); }
         
         if (array_key_exists( 'settlement_batch_bank_account_transaction_funding_date', $vo_json) ) { $o_settlement_batch->setFundingDate( date("m/d/Y H:i:s", strtotime( $vo_json['settlement_batch_bank_account_transaction_funding_date'] ) ) ); }
         
         if (array_key_exists( 'settlement_batch_bank_card_transaction_settlement_date', $vo_json) ) { $o_settlement_batch->setBankCardTransactionSettlementBatchSettlementDate( date("m/d/Y H:i:s", strtotime( $vo_json['settlement_batch_bank_card_transaction_settlement_date'] ) ) ); }
         if (array_key_exists( 'settlement_batch_bank_account_transaction_settlement_date', $vo_json) ) { $o_settlement_batch->setBankAccountTransactionSettlementBatchSettlementDate( date("m/d/Y H:i:s", strtotime( $vo_json['settlement_batch_bank_account_transaction_settlement_date'] ) ) ); }
        
        return $o_settlement_batch;
    }
    
    public function getJSON() {
        
        $o_json = array();
        
        if( !is_null( $this->id_bat_credit_amount ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_credit_amount" ] = $this->getBATCreditAmount();
        }
        if( !is_null( $this->in_bat_credit_count ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_credit_count" ] = $this->getBATCreditCount();
        }
        if( !is_null( $this->id_bat_debit_amount ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_debit_amount" ] = $this->getBATDebitAmount();
        }
        if( !is_null( $this->in_bat_debit_count ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_debit_count" ] = $this->getBATDebitCount();
        }
        if( !is_null( $this->in_bat_batch_id ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_batch_id" ] = $this->getBankAccountTransactionSettlementBatchID();
        }        
        if( !is_null( $this->id_bct_sale_amount ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_sale_amount" ] = $this->getBCTSaleAmount();
        }
        if( !is_null( $this->in_bct_sale_count ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_sale_count" ] = $this->getBCTSaleCount();
        }
        if( !is_null( $this->id_bct_credit_amount ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_credit_amount" ] = $this->getBCTCreditAmount();
        }
        if( !is_null( $this->in_bct_credit_count ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_credit_count" ] = $this->getBCTCreditCount();
        }
        if( !is_null( $this->in_bct_batch_id ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_batch_id" ] = $this->getBankCardTransactionSettlementBatchID();
        } 
        if( !is_null( $this->io_bat_ids ) ) {
            $o_json[ "settlement_batch_bank_account_transaction_ids" ] = $this->getBankAccountTransactionIDs();
        }
        if( !is_null( $this->io_bct_ids ) ) {
            $o_json[ "settlement_batch_bank_card_transaction_ids" ] = $this->getBankCardTransactionIDs();
        }
        
        if( !is_null($this->io_bank_card_transaction_settlement_batch_funding_date ) ) {
            $o_json['settlement_batch_bank_card_transaction_funding_date'] = $this->io_bank_card_transaction_settlement_batch_funding_date;
        }
        
        if( !is_null($this->io_bank_account_transaction_settlement_batch_funding_date ) ) {
            $o_json['settlement_batch_bank_account_transaction_funding_date'] = $this->io_bank_account_transaction_settlement_batch_funding_date;
        }
        
        if( !is_null($this->io_bank_card_transaction_settlement_batch_settlement_date ) ) {
            $o_json['settlement_batch_bank_card_transaction_settlement_date'] = $this->io_bank_card_transaction_settlement_batch_settlement_date;
        }
        
        if( !is_null($this->io_bank_account_transaction_settlement_batch_settlement_date ) ) {
            $o_json['settlement_batch_bank_account_transaction_settlement_date'] = $this->io_bank_account_transaction_settlement_batch_settlement_date;
        }
        
        
        return json_encode( $o_json );
    }
    
}
