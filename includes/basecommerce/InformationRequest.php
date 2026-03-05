<?php

/**
 * Entity housing the attributes of a IVR information request
 */
class InformationRequest {
    
    private $is_source_did;
    private $is_destination_did;
    
    private $is_sdk_username;
    private $is_fee_sdk_username;
    private $id_balance_due;
    private $id_balance_past_due;
    private $id_minimum_payment_amount;
    private $ib_accept_partial_payment;
    private $ib_accept_ach;
    private $ib_accept_cc;
    private $id_ach_fee_amount;
    private $id_ach_fee_percentage;
    private $id_cc_fee_amount;
    private $id_cc_fee_percentage;
    private $is_customer_id;
    private $is_customer_email_address;
    private $is_customer_name;
    private $is_transaction_id;
    private $is_session_id;
    
    private $is_custom_field1;
    private $is_custom_field2;
    private $is_custom_field3;
    private $is_custom_field4;
    private $is_custom_field5;
    private $is_custom_field6;
    private $is_custom_field7;
    private $is_custom_field8;
    private $is_custom_field9;
    private $is_custom_field10;
    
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
     * Return the value of source DID
     * 
     * @return the source did
     */
    function getSourceDID() {
        return $this->is_source_did;
    }
    
    /**
     * Sets the value of source DID
     * 
     * @param $vs_source_did value of source DID
     */
    function setSourceDID( $vs_source_did ) {
        $this->is_source_did = $vs_source_did;
    }
    
    /**
     * Return the value of destination DID
     * 
     * @return the destination DID
     */
    function getDestinationDID() {
        return $this->is_destination_did;
    } 
    
    /**
     * Sets the value of destination DID
     * 
     * @param $vs_destination_did value of destination DID
     */
    function setDestinationDID( $vs_destination_did ) {
        $this->is_destination_did = $vs_destination_did;
    }
    
    /**
     * Returns the SDK Username to process transaction on.
     * 
     * @return SDK Username
     */
    function getSDKUsername() {
        return $this->is_sdk_username;
    }
    
    /**
     * Sets the SDK Username to process transaction on.
     * 
     * @param $vs_sdk_username SDK Username
     */
    function setSDKUsername( $vs_sdk_username ) {
        $this->is_sdk_username = $vs_sdk_username;
    }
    
    /**
     * Returns the fee SDK Username to process fee amount of transaction.
     * 
     * @return fee SDK Username
     */
    function getFeeSDKUsername() {
        return $this->is_fee_sdk_username;
    }
    
    /**
     * Sets the fee SDK Username to process fee amount of transaction.
     *
     * @param $vs_fee_sdk_username fee SDK Username
     */
    function setFeeSDKUsername( $vs_fee_sdk_username ) {
        $this->is_fee_sdk_username = $vs_fee_sdk_username;
    }
    
    /**
     * Returns the balance due to merchant (not including fees for processing)
     * 
     * @return double value of the balance due
     */
    function getBalanceDue() {
        return $this->id_balance_due;
    }
    
    /**
     * Sets the balance due to merchant (not including fees for processing)
     * 
     * @param $vd_balance_due double value of the balance due
     */
    function setBalanceDue( $vd_balance_due ) {
        $this->id_balance_due = $vd_balance_due;
    }
    
    /**
     * Returns the past due amount of balance to merchant.
     * 
     * @return double value of balance past due
     */
    function getBalancePastDue() {
        return $this->id_balance_past_due;
    }
    
    /**
     * Sets the past due amount of balance to merchant.
     * 
     * @param $vd_balance_past_due double value of balance past due
     */
    function setBalancePastDue( $vd_balance_past_due ) {
        $this->id_balance_past_due = $vd_balance_past_due;
    }
    
    /**
     * Returns the minimum amount the system should accept.
     * 
     * @return double value of minimum payment amount
     */
    function getMinimumPaymentAmount() {
        return $this->id_minimum_payment_amount;
    }
    
    /**
     * Set the past due amount of balance to merchant.
     * 
     * @param $vd_minimum_payment_amount double value of minimum payment amount
     */
    function setMinimumPaymentAmount( double $vd_minimum_payment_amount ) {
        $this->id_minimum_payment_amount = $vd_minimum_payment_amount;
    }
    
    /**
     * Returns if the system allows a customer to make a partial payment.
     * 
     * @return true if partial payments allowed, otherwise false
     */
    function isAcceptPartialPayment() {
        return $this->ib_accept_partial_payment;
    } 
    
    /**
     * Sets if the system allows a customer to make a partial payment.
     * 
     * @param $vb_accept_partial_payment true if partial payments allowed, otherwise false
     */
    function setAcceptPartialPayment( $vb_accept_partial_payment ) {
        $this->ib_accept_partial_payment = $vb_accept_partial_payment;
    }
    
    /**
     * Returns if the system should accept an ACH payment.
     * 
     * @return true if ACH payments allowed, otherwise false
     */
    function isAcceptACH() {
        return $this->ib_accept_ach;
    }
    
    /**
     * Sets if the system should accept an ACH payment.
     * 
     * @param $vb_accept_ach true if ACH payments allowed, otherwise false
     */
    function setAcceptACH( $vb_accept_ach ) {
        $this->ib_accept_ach = $vb_accept_ach;
    }
    
    /**
     * Returns if the system should accept an CC payment.
     * 
     * @return true if CC payments allowed, otherwise false
     */
    function isAcceptCC() {
        return $this->ib_accept_cc;
    }
    
    /**
     * Returns if the system should accept an CC payment.
     * 
     * @param $vb_accept_cc true if CC payments allowed, otherwise false
     */
    function setAcceptCC( $vb_accept_cc ) {
        $this->ib_accept_cc = $vb_accept_cc;
    }
    
    /**
     * Returns the fee to process an ACH transaction.
     * 
     * @return ACH fee amount
     */
    function getACHFeeAmount() {
        return $this->id_ach_fee_amount;
    }
    
    /**
     * Sets the fee to process an ACH transaction.
     * 
     * @param $vd_ach_fee_amount ACH fee amount
     */
    function setACHFeeAmount( $vd_ach_fee_amount ) {
        $this->id_ach_fee_amount = $vd_ach_fee_amount;
    }
    
    /**
     * Returns the percentage to add to the ACH fee amount.
     * 
     * @return ACH fee percentage
     */
    function getACHFeePercentage() {
        return $this->id_ach_fee_percentage;
    }
    
    /**
     * Sets the percentage to add to the ACH fee amount.
     * 
     * @param $vd_ach_fee_percentage ACH fee percentage
     */
    function setACHFeePercentage( $vd_ach_fee_percentage ) {
        $this->id_ach_fee_percentage = $vd_ach_fee_percentage;
    }
    
    /**
     * Returns the fee to process a CC transaction.
     * 
     * @return CC fee amount
     */
    function getCCFeeAmount() {
        return $this->id_cc_fee_amount;
    }
    
    /**
     * Sets the fee to process a CC transaction.
     * 
     * @param $vd_cc_fee_amount CC fee amount
     */
    function setCCFeeAmount( $vd_cc_fee_amount ) {
        $this->id_cc_fee_amount = $vd_cc_fee_amount;
    }
    
    /**
     * Returns the percentage to add to the CC fee amount.
     * 
     * @return CC fee percentage
     */
    function getCCFeePercentage() {
        return $this->id_cc_fee_percentage;
    }
    
    /**
     * Sets the percentage to add to the CC fee amount.
     * 
     * @param $vd_cc_fee_percentage CC fee percentage
     */
    function setCCFeePercentage( $vd_cc_fee_percentage ) {
        $this->id_cc_fee_percentage = $vd_cc_fee_percentage;
    }
    
    /**
     * Returns the customer's ID.
     * 
     * @return customer ID
     */
    function getCustomerID() {
        return $this->is_customer_id;
    }
    
    /**
     * Sets the customer's ID.
     * 
     * @param $vs_customer_id customer ID
     */
    function setCustomerID( $vs_customer_id ) {
        $this->is_customer_id = $vs_customer_id;
    }
    
    /**
     * Returns the customer's email address.
     * 
     * @return customer email address
     */
    function getCustomerEmailAddress() {
        return $this->is_customer_email_address;
    }
    
    /**
     * Sets the customer's email address.
     * 
     * @param $vs_customer_email_address customer email address
     */
    function setCustomerEmailAddress( $vs_customer_email_address ) {
        $this->is_customer_email_address = $vs_customer_email_address;
    } 
    
    /**
     * Returns the customer's name.
     * 
     * @return customer name
     */
    function getCustomerName() {
        return $this->is_customer_name;
    }
    
    /**
     * Sets the customer's name.
     * 
     * @param $vs_customer_name customer name
     */
    function setCustomerName( $vs_customer_name ) {
        $this->is_customer_name = $vs_customer_name;       
    }
    
    /**
     * Returns the transaction's ID.
     * 
     * @return transaction ID
     */
    function getTransactionID() {
        return $this->is_transaction_id;
    }
    
    /**
     * Sets the transaction's ID.
     * 
     * @param $vs_transaction_id transaction ID
     */
    function setTransactionID( $vs_transaction_id ) {
        $this->is_transaction_id = $vs_transaction_id;
    }
    
    /**
     * Returns the session ID for this request
     * 
     * @return session ID
     */
    function getSessionID() {
        return $this->is_session_id;
    }
    
    /**
     * Returns the session ID for this request
     * 
     * @param $vs_session_id session ID
     */
    function setSessionID( $vs_session_id ) {
        $this->is_session_id = $vs_session_id;
    }
    
    /**
     * Sets the custom field 1 on the processing transaction
     *
     * @param $vs_custom_field1 custom field 1
     */
    function setCustomField1( $vs_custom_field1 ) {
        $this->is_custom_field1 = $vs_custom_field1;
    }

    /**
     * Returns the custom field 1 on the processing transaction
     *
     * @return the custom field 1
     */
    function getCustomField1() {
        return $this->is_custom_field1;
    }

    /**
     * Sets the custom field 2 on the processing transaction
     *
     * @param $vs_custom_field2 custom field 2
     */
    function setCustomField2( $vs_custom_field2 ) {
        $this->is_custom_field2 = $vs_custom_field2;
    }

    /**
     * Returns the custom field 2 on the processing transaction
     *
     * @return the custom field 2
     */
    function getCustomField2() {
        return $this->is_custom_field2;
    }

    /**
     * Sets the custom field 3 on the processing transaction
     *
     * @param $vs_custom_field3 custom field 3
     */
    function setCustomField3( $vs_custom_field3 ) {
        $this->is_custom_field3 = $vs_custom_field3;
    }

    /**
     * Returns the custom field 3 on the processing transaction
     *
     * @return the custom field 3
     */
    function getCustomField3() {
        return $this->is_custom_field3;
    }

    /**
     * Sets the custom field 4 on the processing transaction
     *
     * @param $vs_custom_field4 custom field 4
     */
    function setCustomField4( $vs_custom_field4 ) {
        $this->is_custom_field4 = $vs_custom_field4;
    }

    /**
     * Returns the custom field 4 on the processing transaction
     *
     * @return the custom field 4
     */
    function getCustomField4() {
        return $this->is_custom_field4;
    }

    /**
     * Sets the custom field 5 on the processing transaction
     *
     * @param $vs_custom_field5 custom field 5
     */
    function setCustomField5( $vs_custom_field5 ) {
        $this->is_custom_field5 = $vs_custom_field5;
    }

    /**
     * Returns the custom field 5 on the processing transaction
     *
     * @return the custom field 5
     */
    function getCustomField5() {
        return $this->is_custom_field5;
    }

    /**
     * Sets the custom field 6 on the processing transaction
     *
     * @param $vs_custom_field6 custom field 6
     */
    function setCustomField6( $vs_custom_field6 ) {
        $this->is_custom_field6 = $vs_custom_field6;
    }

    /**
     * Returns the custom field 6 on the processing transaction
     *
     * @return the custom field 6
     */
    function getCustomField6() {
        return $this->is_custom_field6;
    }

    /**
     * Sets the custom field 7 on the processing transaction
     *
     * @param $vs_custom_field7 custom field 7
     */
    function setCustomField7( $vs_custom_field7 ) {
        $this->is_custom_field7 = $vs_custom_field7;
    }

    /**
     * Returns the custom field 7 on the processing transaction
     *
     * @return the custom field 7
     */
    function getCustomField7() {
        return $this->is_custom_field7;
    }

    /**
     * Sets the custom field 8 on the processing transaction
     *
     * @param $vs_custom_field8 custom field 8
     */
    function setCustomField8( $vs_custom_field8 ) {
        $this->is_custom_field8 = $vs_custom_field8;
    }

    /**
     * Returns the custom field 8 on the processing transaction
     *
     * @return the custom field 8
     */
    function getCustomField8() {
        return $this->is_custom_field8;
    }

    /**
     * Sets the custom field 9 on the processing transaction
     *
     * @param $vs_custom_field9 custom field 9
     */
    function setCustomField9( $vs_custom_field9 ) {
        $this->is_custom_field9 = $vs_custom_field9;
    }

    /**
     * Returns the custom field 9 on the processing transaction
     *
     * @return the custom field 9
     */
    function getCustomField9() {
        return $this->is_custom_field9;
    }

    /**
     * Sets the custom field 10 on the processing transaction
     *
     * @param $vs_custom_field10 custom field 10
     */
    function setCustomField10( $vs_custom_field10 ) {
        $this->is_custom_field10 = $vs_custom_field10;
    }

    /**
     * Returns the custom field 10 on the processing transaction
     *
     * @return the custom field 10
     */
    function getCustomField10() {
        return $this->is_custom_field10;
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
     * @return customer input 2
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
     * @return customer input 3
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
     * @return customer input 4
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
     * @return customer input 5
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
     * @return customer input 6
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
     * @return customer input 7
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
     * @return customer input 8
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
     * @return customer input 9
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
     * @return customer input 10
     */
    function getCustomerInput10() {
        return $this->is_customer_input10;
    }
    
    /**
     * Returns the JSON representation of this Information request.
     * 
     * @return associated array : the json representation
     */
    function getJSON() {
        $o_json = array();
        
        if( !is_null( $this->is_source_did ) ) {
            $o_json[ 'information_request_source_did' ] = $this->is_source_did;
        }
        
        if( !is_null( $this->is_destination_did ) ) {
            $o_json[ 'information_request_destination_did' ] = $this->is_destination_did;
        }
        
        if( !is_null( $this->is_sdk_username ) ) {
            $o_json[ 'information_request_sdk_username' ] = $this->is_sdk_username;
        }
        
        if( !is_null( $this->is_fee_sdk_username ) ) {
            $o_json[ 'information_request_fee_sdk_username' ] = $this->is_fee_sdk_username;
        }
        
        if( !is_null( $this->id_balance_due ) ) {
            $o_json[ 'information_request_balance_due' ] = $this->id_balance_due;
        }
        
        if( !is_null( $this->id_balance_past_due ) ) {
            $o_json[ 'information_request_balance_past_due' ] = $this->id_balance_past_due;
        }
        
        if( !is_null( $this->id_minimum_payment_amount ) ) {
            $o_json[ 'information_request_minimum_payment_amount' ] = $this->id_minimum_payment_amount;
        }
        
        if( !is_null( $this->ib_accept_partial_payment ) ) {
            $o_json[ 'information_request_accept_partial_payment' ] = $this->ib_accept_partial_payment;
        }
        
        if( !is_null( $this->ib_accept_ach ) ) {
            $o_json[ 'information_request_accept_ach' ] = $this->ib_accept_ach;
        }
        
        if( !is_null( $this->ib_accept_cc ) ) {
            $o_json[ 'information_request_accept_cc' ] = $this->ib_accept_cc;
        }
        
        if( !is_null( $this->id_ach_fee_amount ) ) {
            $o_json[ 'information_request_ach_fee_amount' ] = $this->id_ach_fee_amount;
        }
        
        if( !is_null( $this->id_ach_fee_percentage ) ) {
            $o_json[ 'information_request_ach_fee_percentage' ] = $this->id_ach_fee_percentage;
        }
        
        if( !is_null( $this->id_cc_fee_amount ) ) {
            $o_json[ 'information_request_cc_fee_amount' ] = $this->id_cc_fee_amount;
        }
        
        if( !is_null( $this->id_cc_fee_percentage ) ) {
            $o_json[ 'information_request_cc_fee_percentage' ] = $this->id_cc_fee_percentage;
        }
        
        if( !is_null( $this->is_customer_id ) ) {
            $o_json[ 'information_request_customer_id' ] = $this->is_customer_id;
        }
        
        if( !is_null( $this->is_customer_email_address ) ) {
            $o_json[ 'information_request_customer_email_address' ] = $this->is_customer_email_address;
        }
        
        if( !is_null( $this->is_customer_name ) ) {
            $o_json[ 'information_request_customer_name' ] = $this->is_customer_name;
        }
        
        if( !is_null( $this->is_transaction_id ) ) {
            $o_json[ 'information_request_transaction_id' ] = $this->is_transaction_id;
        }
        
        if( !is_null( $this->is_session_id ) ) {
            $o_json[ 'information_request_session_id' ] = $this->is_session_id;
        }
        
        if( !is_null( $this->is_custom_field1 ) ) {
            $o_json[ 'information_request_custom_field1' ] = $this->is_custom_field1;
        }
        
        if( !is_null( $this->is_custom_field2 ) ) {
            $o_json[ 'information_request_custom_field2' ] = $this->is_custom_field2;
        }
        
        if( !is_null( $this->is_custom_field3 ) ) {
            $o_json[ 'information_request_custom_field3' ] = $this->is_custom_field3;
        }
        
        if( !is_null( $this->is_custom_field4 ) ) {
            $o_json[ 'information_request_custom_field4' ] = $this->is_custom_field4;
        }
        
        if( !is_null( $this->is_custom_field5 ) ) {
            $o_json[ 'information_request_custom_field5' ] = $this->is_custom_field5;
        }
        
        if( !is_null( $this->is_custom_field6 ) ) {
            $o_json[ 'information_request_custom_field6' ] = $this->is_custom_field6;
        }
        
        if( !is_null( $this->is_custom_field7 ) ) {
            $o_json[ 'information_request_custom_field7' ] = $this->is_custom_field7;
        }
        
        if( !is_null( $this->is_custom_field8 ) ) {
            $o_json[ 'information_request_custom_field8' ] = $this->is_custom_field8;
        }
        
        if( !is_null( $this->is_custom_field9 ) ) {
            $o_json[ 'information_request_custom_field9' ] = $this->is_custom_field9;
        }
        
        if( !is_null( $this->is_custom_field10 ) ) {
            $o_json[ 'information_request_custom_field10' ] = $this->is_custom_field10;
        }
        
        if( !is_null( $this->is_customer_input1 ) ) {
            $o_json[ 'information_request_customer_input1' ] = $this->is_customer_input1;
        }
        
        if( !is_null( $this->is_customer_input2 ) ) {
            $o_json[ 'information_request_customer_input2' ] = $this->is_customer_input2;
        }
        
        if( !is_null( $this->is_customer_input3 ) ) {
            $o_json[ 'information_request_customer_input3' ] = $this->is_customer_input3;
        }
        
        if( !is_null( $this->is_customer_input4 ) ) {
            $o_json[ 'information_request_customer_input4' ] = $this->is_customer_input4;
        }
        
        if( !is_null( $this->is_customer_input5 ) ) {
            $o_json[ 'information_request_customer_input5' ] = $this->is_customer_input5;
        }
        
        if( !is_null( $this->is_customer_input6 ) ) {
            $o_json[ 'information_request_customer_input6' ] = $this->is_customer_input6;
        }
        
        if( !is_null( $this->is_customer_input7 ) ) { 
            $o_json[ 'information_request_customer_input7' ] = $this->is_customer_input7;
        }
        
        if( !is_null( $this->is_customer_input8 ) ) {
            $o_json[ 'information_request_customer_input8' ] = $this->is_customer_input8;
        }
        
        if( !is_null( $this->is_customer_input9 ) ) {
            $o_json[ 'information_request_customer_input9' ] = $this->is_customer_input9;
        }
        
        if( !is_null( $this->is_customer_input10 ) ) {
            $o_json[ 'information_request_customer_input10' ] = $this->is_customer_input10;
        }
        
        return json_encode( $o_json );
    }
    
    /**
     * Constructs and returns an InformationRequst  object from a given JSONObject.
     * 
     * @param o_json    json containing the InformationRequest type
     * @return     the newly created InformationRequest
     */
    static function buildFromJSON( $vo_json ) {
        $o_ir = new InformationRequest();
        
        if( array_key_exists( 'information_request_source_did', $vo_json ) ) {
            $o_ir->setSourceDID( $vo_json[ 'information_request_source_did' ] );
        }
        
        if( array_key_exists( 'information_request_destination_did', $vo_json ) ) {
            $o_ir->setDestinationDID( $vo_json[ 'information_request_destination_did' ] );
        }
        
        if( array_key_exists( 'information_request_sdk_username', $vo_json ) ) {
            $o_ir->setSDKUsername( $vo_json[ 'information_request_sdk_username' ] );
        }
        
        if( array_key_exists( 'information_request_fee_sdk_username', $vo_json ) ) {
            $o_ir->setFeeSDKUsername( $vo_json[ 'information_request_fee_sdk_username' ] );
        }
        
        if( array_key_exists( 'information_request_balance_due', $vo_json ) ) {
            $o_ir->setBalanceDue( $vo_json[ 'information_request_balance_due' ] );
        }
        
        if( array_key_exists( 'information_request_balance_past_due', $vo_json ) ) {
            $o_ir->setBalancePastDue( $vo_json[ 'information_request_balance_past_due' ] );
        }
        
        if( array_key_exists( 'information_request_minimum_payment_amount', $vo_json ) ) {
            $o_ir->setMinimumPaymentAmount( $vo_json[ 'information_request_minimum_payment_amount' ] );
        }
        
        if( array_key_exists( 'information_request_accept_partial_payment', $vo_json ) ) {
            $o_ir->setAcceptPartialPayment( $vo_json[ 'information_request_accept_partial_payment' ] );
        }
        
        if( array_key_exists( 'information_request_accept_ach', $vo_json ) ) {
            $o_ir->setAcceptACH( $vo_json[ 'information_request_accept_ach' ] );
        }
        
        if( array_key_exists( 'information_request_accept_cc', $vo_json ) ) {
            $o_ir->setAcceptCC( $vo_json[ 'information_request_accept_cc' ] );
        }
        
        if( array_key_exists( 'information_request_ach_fee_amount', $vo_json ) ) {
            $o_ir->setACHFeeAmount( $vo_json[ 'information_request_ach_fee_amount' ] );
        }
        
        if( array_key_exists( 'information_request_ach_fee_percentage', $vo_json ) ) {
            $o_ir->setACHFeePercentage( $vo_json[ 'information_request_ach_fee_percentage' ] );
        }
        
        if( array_key_exists( 'information_request_cc_fee_amount', $vo_json ) ) {
            $o_ir->setCCFeeAmount( $vo_json[ 'information_request_cc_fee_amount' ] );
        }
        
        if( array_key_exists( 'information_request_cc_fee_percentage', $vo_json ) ) {
            $o_ir->setCCFeePercentage( $vo_json[ 'information_request_cc_fee_percentage' ] );
        }
        
        if( array_key_exists( 'information_request_customer_id', $vo_json ) ) {
            $o_ir->setCustomerID( $vo_json[ 'information_request_customer_id' ] );
        }
        
        if( array_key_exists( 'information_request_customer_email_address', $vo_json ) ) {
            $o_ir->setCustomerEmailAddress( $vo_json[ 'information_request_customer_email_address' ] );
        }
        
        if( array_key_exists( 'information_request_customer_name', $vo_json ) ) {
            $o_ir->setCustomerName( $vo_json[ 'information_request_customer_name' ] );
        }
        
        if( array_key_exists( 'information_request_transaction_id', $vo_json ) ) {
            $o_ir->setTransactionID( $vo_json[ 'information_request_transaction_id' ] );
        }
        
        if( array_key_exists( 'information_request_session_id', $vo_json ) ) {
            $o_ir->setSessionID( $vo_json[ 'information_request_session_id' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field1', $vo_json ) ) {
            $o_ir->setCustomField1( $vo_json[ 'information_request_custom_field1' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field2', $vo_json ) ) {
            $o_ir->setCustomField2( $vo_json[ 'information_request_custom_field2' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field3', $vo_json ) ) {
            $o_ir->setCustomField3( $vo_json[ 'information_request_custom_field3' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field4', $vo_json ) ) {
            $o_ir->setCustomField4( $vo_json[ 'information_request_custom_field4' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field5', $vo_json ) ) {
            $o_ir->setCustomField5( $vo_json[ 'information_request_custom_field5' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field6', $vo_json ) ) {
            $o_ir->setCustomField6( $vo_json[ 'information_request_custom_field6' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field7', $vo_json ) ) {
            $o_ir->setCustomField7( $vo_json[ 'information_request_custom_field7' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field8', $vo_json ) ) {
            $o_ir->setCustomField8( $vo_json[ 'information_request_custom_field8' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field9', $vo_json ) ) {
            $o_ir->setCustomField9( $vo_json[ 'information_request_custom_field9' ] );
        }
        
        if( array_key_exists( 'information_request_custom_field10', $vo_json ) ) {
            $o_ir->setCustomField10( $vo_json[ 'information_request_custom_field10' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input1', $vo_json ) ) {
            $o_ir->setCustomerInput1( $vo_json[ 'information_request_customer_input1' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input2', $vo_json ) ) {
            $o_ir->setCustomerInput2( $vo_json[ 'information_request_customer_input2' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input3', $vo_json ) ) {
            $o_ir->setCustomerInput3( $vo_json[ 'information_request_customer_input3' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input4', $vo_json ) ) {
            $o_ir->setCustomerInput4( $vo_json[ 'information_request_customer_input4' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input5', $vo_json ) ) {
            $o_ir->setCustomerInput5( $vo_json[ 'information_request_customer_input5' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input6', $vo_json ) ) {
            $o_ir->setCustomerInput6( $vo_json[ 'information_request_customer_input6' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input7', $vo_json ) ) {
            $o_ir->setCustomerInput7( $vo_json[ 'information_request_customer_input7' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input8', $vo_json ) ) {
            $o_ir->setCustomerInput8( $vo_json[ 'information_request_customer_input8' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input9', $vo_json ) ) {
            $o_ir->setCustomerInput9( $vo_json[ 'information_request_customer_input9' ] );
        }
        
        if( array_key_exists( 'information_request_customer_input10', $vo_json ) ) {
            $o_ir->setCustomerInput10( $vo_json[ 'information_request_customer_input10' ] );
        }
        
        return $o_ir;
    }
}
