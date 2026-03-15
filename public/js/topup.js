document.addEventListener('livewire:init', () => {
    //Stripe
    Livewire.on("initStripe", (data) => {
        var stripe = Stripe(data[0]);
        stripe.redirectToCheckout({ sessionId: "" + data[1] + "" });
    });

    //Paystack
    Livewire.on("initPaystack", (data) => {
        let handler = PaystackPop.setup({
            key: data[0],
            email: data[1],
            amount: data[2],
            currency: data[3],
            ref: "" + data[4] + "",
            onClose: function() {
                window.location.href = ""+data[5]+"";
            },
            callback: function(response) {
                window.location.href = ""+data[5]+"";
            }
        });
        handler.openIframe();
    });

    //Razorpay
    Livewire.on("initRazorpay", (data) => {
        console.log("Data ==>"+data);
        var options = {
            key: "" + data[0] + "",
            amount: "" + data[1] + "",
            currency: "" + data[2] + "",
            name: "" + data[3] + "",
            description: "",
            image: "" + data[4] + "",
            order_id: "" + data[5] + "",
            handler: function(response) {
                window.location.href = ""+data[6]+"";
            },
            theme: {}
        };
        console.log(options);
        var rzp1 = new Razorpay(options);
        rzp1.on("payment.failed", function(response) {
            window.location.href = ""+data[6]+"";
        });
        rzp1.open();
    });

    //Flutterwave
    Livewire.on("initFlwPayment", (data) => {
        FlutterwaveCheckout({
            public_key: "" + data[0] + "",
            tx_ref: "" + data[1] + "",
            amount: "" + data[2] + "",
            currency: "" + data[3] + "",
            country: "" + data[4] + "",
            payment_options: "card,mobilemoney,ussd,banktransfer",
            redirect_url: "" + data[5] + "",
            meta: {},
            customer: {
                email: "" + data[6][0] + "",
                phone_number: "" + data[6][1] + "",
                name: "" + data[6][2] + ""
            },
            callback: function(data) {
                console.log(data);
            },
            onclose: function() {},
            customizations: {
                title: "" + data[7][0] + "",
                description: "",
                logo: "" + data[7][1] + ""
            }
        });
    });

    //paypal
    Livewire.on("initPaypalPayment", (mainData) => {
        paypal
            .Buttons({
                createOrder: function(data, actions) {
                    return actions.order.create({
                        purchase_units: [
                            {
                                amount: {
                                    value: mainData[0],
                                    currency: mainData[1],
                                }
                            }
                        ]
                    });
                },
                onApprove: function(data, actions) {
                    return actions.order.capture().then(function(details) {
                        window.location.href = "" + mainData[2] + "&transaction_id="+details["id"]+"";
                    });
                }
            })
            .render("#paypal-button-container");
    });
});
