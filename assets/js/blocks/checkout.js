/**
 * External dependencies
 */
const { registerPaymentMethod } = window.wc.wcBlocksRegistry;
const { getSetting } = window.wc.wcSettings;
const { decodeEntities } = window.wp.htmlEntities;
const { createElement, useState, useEffect } = window.wp.element;

/**
 * Internal dependencies
 */
const settings = getSetting('basecommerce_data', {});

// Debug: Log settings to console
console.log('BaseCommerce Settings:', settings);

/**
 * Label component
 */
const Label = () => {
    return createElement(
        'span',
        { className: 'wc-block-components-payment-method-label' },
        decodeEntities(settings.title || 'Credit Card')
    );
};

/**
 * Content component - Credit card form fields
 */
const Content = (props) => {
    const { eventRegistration, emitResponse } = props;
    const { onPaymentSetup } = eventRegistration;

    const [cardNumber, setCardNumber] = useState('');
    const [cardExpiry, setCardExpiry] = useState('');
    const [cardCvc, setCardCvc] = useState('');

    useEffect(() => {
        const unsubscribe = onPaymentSetup(async () => {
            console.log('BaseCommerce: onPaymentSetup called');
            console.log('Card Number:', cardNumber);
            console.log('Card Expiry:', cardExpiry);
            console.log('Card CVC:', cardCvc);

            // Validate card fields
            if (!cardNumber || cardNumber.replace(/\s/g, '').length < 13) {
                return {
                    type: emitResponse.responseTypes.ERROR,
                    message: 'Card number is required',
                    messageContext: emitResponse.noticeContexts.PAYMENTS,
                };
            }

            if (!cardExpiry || !cardExpiry.match(/^\d{2}\s*\/\s*\d{2}$/)) {
                return {
                    type: emitResponse.responseTypes.ERROR,
                    message: 'Card expiry is required',
                    messageContext: emitResponse.noticeContexts.PAYMENTS,
                };
            }

            if (!cardCvc || cardCvc.length < 3) {
                return {
                    type: emitResponse.responseTypes.ERROR,
                    message: 'Card code is required',
                    messageContext: emitResponse.noticeContexts.PAYMENTS,
                };
            }

            // Return payment data
            return {
                type: emitResponse.responseTypes.SUCCESS,
                meta: {
                    paymentMethodData: {
                        'basecommerce-card-number': cardNumber.replace(/\s/g, ''),
                        'basecommerce-card-expiry': cardExpiry.replace(/\s/g, ''),
                        'basecommerce-card-cvc': cardCvc,
                    },
                },
            };
        });

        return unsubscribe;
    }, [onPaymentSetup, cardNumber, cardExpiry, cardCvc, emitResponse]);

    return createElement(
        'div',
        { className: 'wc-basecommerce-payment-fields' },
        settings.description && createElement(
            'p',
            null,
            decodeEntities(settings.description)
        ),
        settings.testMode && createElement(
            'p',
            { style: { color: '#856404', backgroundColor: '#fff3cd', padding: '10px', borderRadius: '3px', marginBottom: '15px' } },
            'TEST MODE ENABLED. Use test card numbers.'
        ),
        createElement(
            'div',
            { className: 'wc-basecommerce-credit-card-form' },
            // Card Number
            createElement(
                'p',
                { className: 'form-row form-row-wide' },
                createElement(
                    'label',
                    { htmlFor: 'basecommerce-card-number' },
                    'Card Number ',
                    createElement('span', { className: 'required' }, '*')
                ),
                createElement('input', {
                    id: 'basecommerce-card-number',
                    name: 'basecommerce-card-number',
                    className: 'input-text wc-credit-card-form-card-number',
                    type: 'tel',
                    inputMode: 'numeric',
                    autoComplete: 'cc-number',
                    placeholder: '•••• •••• •••• ••••',
                    required: true,
                    value: cardNumber,
                    onChange: (e) => {
                        // Format card number with spaces
                        let value = e.target.value.replace(/\s/g, '');
                        let formattedValue = value.match(/.{1,4}/g)?.join(' ') || value;
                        setCardNumber(formattedValue);
                    }
                })
            ),
            // Expiry and CVC row
            createElement(
                'div',
                { style: { display: 'flex', gap: '15px' } },
                // Card Expiry
                createElement(
                    'p',
                    { className: 'form-row', style: { flex: '1' } },
                    createElement(
                        'label',
                        { htmlFor: 'basecommerce-card-expiry' },
                        'Expiry (MM/YY) ',
                        createElement('span', { className: 'required' }, '*')
                    ),
                    createElement('input', {
                        id: 'basecommerce-card-expiry',
                        name: 'basecommerce-card-expiry',
                        className: 'input-text wc-credit-card-form-card-expiry',
                        type: 'tel',
                        inputMode: 'numeric',
                        autoComplete: 'cc-exp',
                        placeholder: 'MM / YY',
                        required: true,
                        maxLength: 7,
                        value: cardExpiry,
                        onChange: (e) => {
                            // Format expiry date
                            let value = e.target.value.replace(/\D/g, '');
                            if (value.length >= 2) {
                                value = value.slice(0, 2) + ' / ' + value.slice(2, 4);
                            }
                            setCardExpiry(value);
                        }
                    })
                ),
                // Card CVC
                createElement(
                    'p',
                    { className: 'form-row', style: { flex: '1' } },
                    createElement(
                        'label',
                        { htmlFor: 'basecommerce-card-cvc' },
                        'Card Code (CVC) ',
                        createElement('span', { className: 'required' }, '*')
                    ),
                    createElement('input', {
                        id: 'basecommerce-card-cvc',
                        name: 'basecommerce-card-cvc',
                        className: 'input-text wc-credit-card-form-card-cvc',
                        type: 'tel',
                        inputMode: 'numeric',
                        autoComplete: 'off',
                        placeholder: 'CVC',
                        required: true,
                        maxLength: 4,
                        value: cardCvc,
                        onChange: (e) => {
                            // Only allow numbers
                            const value = e.target.value.replace(/\D/g, '');
                            setCardCvc(value);
                        }
                    })
                )
            )
        )
    );
};

/**
 * BaseCommerce payment method configuration
 */
const BaseCommercePaymentMethod = {
    name: 'basecommerce',
    label: createElement(Label),
    content: createElement(Content),
    edit: createElement(Content),
    canMakePayment: () => true,
    ariaLabel: decodeEntities(settings.title || 'Credit Card'),
    supports: {
        features: settings.supports || ['products'],
    },
};

registerPaymentMethod(BaseCommercePaymentMethod);
