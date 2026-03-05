<?php

class MerlinChargeback {
    
    private $id_amount;
    private $in_case_type;
    private $in_processor;
    private $in_card_brand;
    private $in_merchant_category_code;
    private $is_reason_code;
    private $in_transaction_code;
    private $is_document_indicator;
    private $is_request_id;
    private $is_family_id;
    private $is_case_number;
    private $is_cardholder_account;
    private $is_merchant_number;
    private $is_issuer_reference_number;
    private $io_post_date;
    private $io_transaction_date;
    private $io_received_date;
    private $io_load_date;
    private $is_acquirer_ref_num;
    private $is_record_type;
    private $is_member_message_block;
    private $is_authorization_code;
    
    private $is_resolved_to;
    private $io_resolved_date;
    private $id_bank_amount;
    private $is_bank_comment;
    private $id_merchant_amount;
    private $is_merchant_comment;
    private $is_gl_comment_one;
    private $id_gl_amount_one;
    private $in_bank_card_transaction_id;
     
    
    /**
     * returns the amount
     * @return the amount
     */
    public function getAmount() {
        
        return $this->id_amount;
    }
    
    /**
     * sets the amount
     * @param type $vd_amount the amount
     */
    public function setAmount( $vd_amount ) {
        
        $this->id_amount = $vd_amount;
    }
    
    /**
     * returns the case type
     * @return the case type
     */
    public function getCaseType() {
        
        return $this->in_case_type;
    }
    
    /**
     * sets the case type
     * @param type $vn_case_type the case type
     */
    public function setCaseType( $vn_case_type ) {
        
        $this->in_case_type = $vn_case_type;
    }
    
    /**
     * returns the processor
     * @return the processor
     */
    public function getProcessor() {
        
        return $this->in_processor;
    }
    
    /**
     * sets the processor
     * @param type $vn_processor the processor
     */
    public function setProcessor( $vn_processor ) {
        
        $this->in_processor = $vn_processor;
    }
    
    /**
     * returns the card brand
     * @return the card brand
     */
    public function getCardBrand() {
        
        return $this->in_card_brand;
    }
    
    /**
     * sets the card brand
     * @param type $vn_card_brand the card brand
     */
    public function setCardBrand( $vn_card_brand ) {
        
        $this->in_card_brand = $vn_card_brand;
    }
    
    /**
     * returns the merchant category code
     * @return the merchant category code
     */
    public function getMerchantCategoryCode() {
        
        return $this->in_merchant_category_code;
    }
    
    /**
     * sets the merchant category code
     * @param type $vn_merchant_category_code the merchant category code
     */
    public function setMerchantCategoryCode( $vn_merchant_category_code ) {
        
        $this->in_merchant_category_code = $vn_merchant_category_code;
    }
    
    /**
     * returns the reason code
     * @return the reason code
     */
    public function getReasonCode() {
        
        return $this->is_reason_code;
    }
    
    /**
     * sets the reason code
     * @param type $vs_reason_code the reason code
     */
    public function setReasonCode( $vs_reason_code ) {
        
        $this->is_reason_code = $vs_reason_code;
    }
    
    /**
     * returns the transaction code
     * @return the transaction code
     */
    public function getTransactionCode() {
        
        return $this->in_transaction_code;
    }
    
    /**
     * sets the transaction code
     * @param type $vn_transaction_code the transaction code
     */
    public function setTransactionCode( $vn_transaction_code ) {
        
        $this->in_transaction_code = $vn_transaction_code;
    }
    
    /**
     * returns the document indicator
     * @return the document indicator
     */
    public function getDocumentIndicator() {
        
        return $this->is_document_indicator;
    }
    
    /**
     * sets the document indicator
     * @param type $vs_document_indicator the document indicator
     */
    public function setDocumentIndicator( $vs_document_indicator ) {
        
        $this->is_document_indicator = $vs_document_indicator;
    }
    
    /**
     * returns the request ID
     * @return the request ID
     */
    public function getRequestId() {
        
        return $this->is_request_id;
    }
    
    /**
     * sets the request ID
     * @param type $vs_request_id the request ID
     */
    public function setRequestId( $vs_request_id ) {
        
        $this->is_request_id = $vs_request_id;
    }
    
    /**
     * returns the family ID
     * @return the family ID
     */
    public function getFamilyId() {
        
        return $this->is_family_id;
    }
    
    /**
     * sets the family ID
     * @param type $vs_family_id the family ID
     */
    public function setFamilyId( $vs_family_id ) {
        
        $this->is_family_id = $vs_family_id;
    }
    
    
   /**
     * returns the case number
     * @return the case number
     */
    public function getCaseNumber() {
        
        return $this->is_case_number;
    }
    
    /**
     * sets the case number
     * @param type $vs_case_number the case number
     */
    public function setCaseNumber( $vs_case_number ) {
        
        $this->is_case_number = $vs_case_number;
    }
    
    /**
     * returns the cardholder account
     * @return the cardholder account
     */
    public function getCardholderAccount() {
        
        return $this->is_cardholder_account;
    }
    
    /**
     * sets the cardholder account
     * @param type $vs_cardholder_account the cardholder account
     */
    public function setCardholderAccount( $vs_cardholder_account ) {
        
        $this->is_cardholder_account = $vs_cardholder_account;
    }
    
    /**
     * returns the merchant number
     * @return the merchant number
     */
    public function getMerchantNumber() {
        
        return $this->is_merchant_number;
    }
    
    /**
     * sets the merchant number
     * @param type $vs_merchant_number the merchant number
     */
    public function setMerchantNumber( $vs_merchant_number ) {
        
        $this->is_merchant_number = $vs_merchant_number;
    }
    
    /**
     * returns the issuer reference number
     * @return the issuer reference number
     */
    public function getIssuerReferenceNumber() {
        
        return $this->is_issuer_reference_number;
    }
    
    /**
     * sets the issuer reference number
     * @param type $vs_issuer_reference_number the issuer reference number
     */
    public function setIssuerReferenceNumber( $vs_issuer_reference_number ) {
        
        $this->is_issuer_reference_number = $vs_issuer_reference_number;
    }
    
    /**
     * returns the post date
     * @return the post date
     */
    public function getPostDate() {
        
        return $this->io_post_date;
    }
    
    /**
     * sets the post date
     * @param type $vo_post_date the post date
     */
    public function setPostDate( $vo_post_date ) {
        
        $this->io_post_date = $vo_post_date;
    }
    
    /**
     * returns the transaction date
     * @return the transaction date
     */
    public function getTransactionDate() {
        
        return $this->io_transaction_date;
    }
    
    /**
     * sets the transaction date
     * @param type $vo_transaction_date the transaction date
     */
    public function setTransactionDate( $vo_transaction_date ) {
        
        $this->io_transaction_date = $vo_transaction_date;
    }
    
    /**
     * returns the received date
     * @return the received date
     */
    public function getReceivedDate() {
        
        return $this->io_received_date;
    }
    
    /**
     * sets the received date
     * @param type $vo_received_date the received date
     */
    public function setReceivedDate( $vo_received_date ) {
        
        $this->io_received_date = $vo_received_date;
    }
    
    /**
     * returns the load date
     * @return the load date
     */
    public function getLoadDate() {
        
        return $this->io_load_date;
    }
    
    /**
     * sets the load date
     * @param type $vo_load_date the load date
     */
    public function setLoadDate( $vo_load_date ) {
        
        $this->io_load_date = $vo_load_date;
    }
    
    /**
     * returns the acquirer reference number
     * @return the acquirer reference number
     */
    public function getAcquirerRefNum() {
        
        return $this->is_acquirer_ref_num;
    }
    
    /**
     * sets the acquirer reference number
     * @param type $vs_acquirer_ref_num the acquirer reference number
     */
    public function setAcquirerRefNum( $vs_acquirer_ref_num ) {
        
        $this->is_acquirer_ref_num = $vs_acquirer_ref_num;
    }
    
    /**
     * returns the record type
     * @return the record type
     */
    public function getRecordType() {
        
        return $this->is_record_type;
    }
    
    /**
     * sets the record type
     * @param type $vs_record_type the record type
     */
    public function setRecordType( $vs_record_type ) {
        
        $this->is_record_type = $vs_record_type;
    }
    
    /**
     * returns the member message block
     * @return the member message block
     */
    public function getMemberMessageBlock() {
        
        return $this->is_member_message_block;
    }
    
    /**
     * sets the member message block
     * @param type $vs_member_message_block the member message block
     */
    public function setMemberMessageBlock( $vs_member_message_block ) {
        
        $this->is_member_message_block = $vs_member_message_block;
    }
    
    /**
     * returns the authorization code
     * @return the authorization code
     */
    public function getAuthorizationCode() {
        
        return $this->is_authorization_code;
    }
    
    /**
     * sets the authorization code
     * @param type $vs_authorization_code the authorization code
     */
    public function setAuthorizationCode( $vs_authorization_code ) {
        
        $this->is_authorization_code = $vs_authorization_code;
    }
    
    /**
     * returns the bank amount
     * @return the bank amount
     */
    public function getBankAmount() {
        
        return $this->id_bank_amount;
    }
    
    /**
     * sets the bank amount
     * @param type $vd_bank_amount the bank amount
     */
    public function setBankAmount( $vd_bank_amount ) {
        
        $this->id_bank_amount = $vd_bank_amount;
    }
    
    /**
     * returns the merchant amount
     * @return the merchant amount
     */
    public function getMerchantAmount() {
        
        return $this->id_merchant_amount;
    }
    
    /**
     * sets the merchant amount
     * @param type $vd_merchant_amount the merchant amount
     */
    public function setMerchantAmount( $vd_merchant_amount ) {
        
        $this->id_merchant_amount = $vd_merchant_amount;
    }
    
    /**
     * returns the GL amount one
     * @return the GL amount one
     */
    public function getGlAmountOne() {
        
        return $this->id_gl_amount_one;
    }
    
    /**
     * sets the GL amount one
     * @param type $vd_gl_amount_one the GL amount one
     */
    public function setGlAmountOne( $vd_gl_amount_one ) {
        
        $this->id_gl_amount_one = $vd_gl_amount_one;
    }
    
    /**
     * returns the resolved date
     * @return the resolved date
     */
    public function getResolvedDate() {
        
        return $this->io_resolved_date;
    }
    
    /**
     * sets the resolved date
     * @param type $vo_resolved_date the resolved date
     */
    public function setResolvedDate( $vo_resolved_date ) {
        
        $this->io_resolved_date = $vo_resolved_date;
    }
    
    /**
     * returns the resolved to
     * @return the resolved to
     */
    public function getResolvedTo() {
        
        return $this->is_resolved_to;
    }
    
    /**
     * sets the resolved to
     * @param type $vs_resolved_to the resolved to
     */
    public function setResolvedTo( $vs_resolved_to ) {
        
        $this->is_resolved_to = $vs_resolved_to;
    }
    
    /**
     * returns the bank comment
     * @return the bank comment
     */
    public function getBankComment() {
        
        return $this->is_bank_comment;
    }
    
    /**
     * sets the bank comment
     * @param type $vs_bank_comment the bank comment
     */
    public function setBankComment( $vs_bank_comment ) {
        
        $this->is_bank_comment = $vs_bank_comment;
    }
    
    /**
     * returns the merchant comment
     * @return the merchant comment
     */
    public function getMerchantComment() {
        
        return $this->is_merchant_comment;
    }
    
    /**
     * sets the merchant comment
     * @param type $vs_merchant_comment the merchant comment
     */
    public function setMerchantComment( $vs_merchant_comment ) {
        
        $this->is_merchant_comment = $vs_merchant_comment;
    }
    
    /**
     * returns the GL comment one
     * @return the GL comment one
     */
    public function getGlCommentOne() {
        
        return $this->is_gl_comment_one;
    }
    
    /**
     * sets the GL comment one
     * @param type $vs_gl_comment_one the GL comment one
     */
    public function setGlCommentOne( $vs_gl_comment_one ) {
        
        $this->is_gl_comment_one = $vs_gl_comment_one;
    }
    
    /**
     * returns the bank card transaction ID
     * @return the bank card transaction ID
     */
    public function getBankCardTransactionID() {
        
        return $this->in_bank_card_transaction_id;
    }
    
    /**
     * sets the bank bank card transaction ID
     * @param type $vn_bank_card_transaction_id the bank card transaction ID
     */
    public function setBankCardTransactionID( $vn_bank_card_transaction_id ) {
        
        $this->in_bank_card_transaction_id = $vn_bank_card_transaction_id;
    }
    
    
    /**
     * builds a MerlinChargeback object from the passed in JSON object
     * @param type $o_data JSON representation of a MerlinChargeback
     * @return MerlinChargeback object
     */
    static function buildFromJSON( $o_data ) {
        
        $o_instance = new MerlinChargeback();
        
        if ( array_key_exists( 'merlin_chargeback_amount', $o_data ) ) {
            
            $o_instance->setAmount( $o_data['merlin_chargeback_amount'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_case_type', $o_data ) ) {
            
            $o_instance->setCaseType( $o_data['merlin_chargeback_case_type'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_processor', $o_data ) ) {
            
            $o_instance->setProcessor( $o_data['merlin_chargeback_processor'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_card_brand', $o_data ) ) {
            
            $o_instance->setCardBrand( $o_data['merlin_chargeback_card_brand'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_merchant_category_code', $o_data ) ) {
            
            $o_instance->setMerchantCategoryCode( $o_data['merlin_chargeback_merchant_category_code'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_reason_code', $o_data ) ) {
            
            $o_instance->setReasonCode( $o_data['merlin_chargeback_reason_code'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_transaction_code', $o_data ) ) {
            
            $o_instance->setTransactionCode( $o_data['merlin_chargeback_transaction_code'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_document_indicator', $o_data ) ) {
            
            $o_instance->setDocumentIndicator( $o_data['merlin_chargeback_document_indicator'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_request_id', $o_data ) ) {
            
            $o_instance->setRequestId( $o_data['merlin_chargeback_request_id'] );  
        }
        
        if ( array_key_exists( 'merlin_chargeback_family_id', $o_data ) ) {
            
            $o_instance->setFamilyId( $o_data['merlin_chargeback_family_id'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_case_number', $o_data ) ) {
            
            $o_instance->setCaseNumber( $o_data['merlin_chargeback_case_number'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_cardholder_account', $o_data ) ) {
            
            $o_instance->setCardholderAccount( $o_data['merlin_chargeback_cardholder_account'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_merchant_number', $o_data ) ) {
            
            $o_instance->setMerchantNumber( $o_data['merlin_chargeback_merchant_number'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_issuer_reference_number', $o_data ) ) {
            
            $o_instance->setIssuerReferenceNumber( $o_data['merlin_chargeback_issuer_reference_number'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_post_date', $o_data ) ) {
            
            $o_instance->setPostDate( $o_data['merlin_chargeback_post_date'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_transaction_date', $o_data ) ) {
            
            $o_instance->setTransactionDate( $o_data['merlin_chargeback_transaction_date'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_received_date', $o_data ) ) {
            
            $o_instance->setReceivedDate( $o_data['merlin_chargeback_received_date'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_load_date', $o_data ) ) {
            
            $o_instance->setLoadDate( $o_data['merlin_chargeback_load_date'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_acquirer_reference_number', $o_data ) ) {
            
            $o_instance->setAcquirerRefNum( $o_data['merlin_chargeback_acquirer_reference_number'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_record_type', $o_data ) ) {
            
            $o_instance->setRecordType( $o_data['merlin_chargeback_record_type'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_member_message_block', $o_data ) ) {
            
            $o_instance->setMemberMessageBlock( $o_data['merlin_chargeback_member_message_block'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_authorization_code', $o_data ) ) {
            
            $o_instance->setAuthorizationCode( $o_data['merlin_chargeback_authorization_code'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_resolved_to', $o_data ) ) {
            
            $o_instance->setResolvedTo( $o_data['merlin_chargeback_resolved_to'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_resolved_date', $o_data ) ) {
            
            $o_instance->setResolvedDate( $o_data['merlin_chargeback_resolved_date'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_bank_amount', $o_data ) ) {
            
            $o_instance->setBankAmount( $o_data['merlin_chargeback_bank_amount'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_bank_comment', $o_data ) ) {
            
            $o_instance->setBankComment( $o_data['merlin_chargeback_bank_comment'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_merchant_amount', $o_data ) ) {
            
            $o_instance->setMerchantAmount( $o_data['merlin_chargeback_merchant_amount'] );
        }
        
        if ( array_key_exists( 'merlin_chargeback_merchant_comment', $o_data ) ) {
            
            $o_instance->setMerchantComment( $o_data['merlin_chargeback_merchant_comment'] ); 
        }
        
        if ( array_key_exists( 'merlin_chargeback_gl_amount_one', $o_data) ) {
            
            $o_instance->setGlAmountOne( $o_data['merlin_chargeback_gl_amount_one'] );  
        }
        
        if ( array_key_exists( 'merlin_chargeback_gl_comment_one', $o_data ) ) {
            
            $o_instance->setGlCommentOne( $o_data['merlin_chargeback_gl_comment_one'] ); 
        }
        
        if ( array_key_exists( 'bank_card_transaction_id', $o_data ) ) {
            
            $o_instance->setBankCardTransactionID( $o_data['bank_card_transaction_id'] );
        }
        
        
        return $o_instance;
    }
    
    /**
     * returns a JSON object represenation of MerlinChargeback
     * @return a JSON object represenation of MerlinChargeback
     */
    public function getJSON() {
        
        $o_array = array();
        

        if ( !is_null( $this->id_amount ) ) {
            
            $o_array['merlin_chargeback_amount'] = $this->id_amount;
        }
        
        if ( !is_null( $this->in_case_type ) ) {
            
            $o_array['merlin_chargeback_case_type'] = $this->in_case_type;
        }
        
        if ( !is_null( $this->in_processor ) ) {
            
            $o_array['merlin_chargeback_processor'] = $this->in_processor;
        }
        
        if ( !is_null( $this->in_card_brand ) ) {
            
            $o_array['merlin_chargeback_card_brand'] = $this->in_card_brand;
        }
        
        if ( !is_null( $this->in_merchant_category_code ) ) {
            
            $o_array['merlin_chargeback_merchant_category_code'] = $this->in_merchant_category_code;
        }
       
        if ( !is_null( $this->is_reason_code ) ) {
            
            $o_array['merlin_chargeback_reason_code'] = $this->is_reason_code;
        }
        
        if ( !is_null( $this->in_transaction_code ) ) {
            
            $o_array['merlin_chargeback_transaction_code'] = $this->in_transaction_code;
        }
        
        if ( !is_null( $this->is_document_indicator ) ) {
            
            $o_array['merlin_chargeback_document_indicator'] = $this->is_document_indicator;
        }
        
        if ( !is_null( $this->is_request_id ) ) {
            
            $o_array['merlin_chargeback_request_id'] = $this->is_request_id;
        }
        
        if ( !is_null( $this->is_family_id ) ) {
            
            $o_array['merlin_chargeback_family_id'] = $this->is_family_id;
        }
        
        if ( !is_null( $this->is_case_number ) ) {
            
            $o_array['merlin_chargeback_case_number'] = $this->is_case_number;
        }
        
        if ( !is_null( $this->is_cardholder_account ) ) {
            
            $o_array['merlin_chargeback_cardholder_account'] = $this->is_cardholder_account;
        }
        
        if ( !is_null( $this->is_merchant_number ) ) {
            
            $o_array['merlin_chargeback_merchant_number'] = $this->is_merchant_number;
        }
        
        if ( !is_null( $this->io_post_date ) ) {
            
            $o_array['merlin_chargeback_post_date'] = $this->io_post_date;
        }
        
        if ( !is_null( $this->io_transaction_date ) ) {
            
            $o_array['merlin_chargeback_transaction_date'] = $this->io_transaction_date;
        }
        
        if ( !is_null( $this->io_received_date ) ) {
            
            $o_array['merlin_chargeback_received_date'] = $this->io_received_date;
        }
        
        if ( !is_null( $this->io_load_date ) ) {
            
            $o_array['merlin_chargeback_load_date'] = $this->io_load_date;
        }
        
        if ( !is_null( $this->is_acquirer_ref_num ) ) {
            
            $o_array['merlin_chargeback_acquirer_reference_number'] = $this->is_acquirer_ref_num;
        }
        
        if ( !is_null( $this->is_record_type ) ) {
            
            $o_array['merlin_chargeback_record_type'] = $this->is_record_type;
        }
        
        if ( !is_null( $this->is_member_message_block ) ) {
            
            $o_array['merlin_chargeback_member_message_block'] = $this->is_member_message_block;
        }
        
        if ( !is_null( $this->is_authorization_code ) ) {
            
            $o_array['merlin_chargeback_authorization_code'] = $this->is_authorization_code;
        }
        
        if ( !is_null( $this->is_resolved_to ) ) {
            
            $o_array['merlin_chargeback_resolved_to'] = $this->is_resolved_to;
        }
        
        if ( !is_null( $this->io_resolved_date ) ) {
            
            $o_array['merlin_chargeback_resolved_date'] = $this->io_resolved_date;
        }
        
        if ( !is_null( $this->id_bank_amount ) ) {
            
            $o_array['merlin_chargeback_bank_amount'] = $this->id_bank_amount;
        }
        
        if ( !is_null( $this->is_bank_comment ) ) {
            
            $o_array['merlin_chargeback_bank_comment'] = $this->is_bank_comment;
        }
        
        if ( !is_null( $this->id_merchant_amount ) ) {
            
            $o_array['merlin_chargeback_merchant_amount'] = $this->id_merchant_amount;
        }
        
        if ( !is_null( $this->is_merchant_comment ) ) {
            
            $o_array['merlin_chargeback_merchant_comment'] = $this->is_merchant_comment;
        }
        
        if ( !is_null( $this->id_gl_amount_one ) ) {
            
            $o_array['merlin_chargeback_gl_amount_one'] = $this->id_gl_amount_one;
        }
        
        if ( !is_null( $this->is_gl_comment_one ) ) {
            
            $o_array['merlin_chargeback_gl_comment_one'] = $this->is_gl_comment_one;
        }
        
        if ( !is_null( $this->in_bank_card_transaction_id ) ) {
            
            $o_array['bank_card_transaction_id'] = $this->in_bank_card_transaction_id;
        }
        
        return json_encode( $o_array );
    }  
}