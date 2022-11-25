import React from "react";

const PaymentOptions = () => {

const paymentDetails= ["Insurance","IHS / Tribal / Urban (ITU) funds", "Medicaid / Medicare / Tricare","I need a sliding scale / free treatment","I’ll pay for myself"];

    return(
        <>
        <div className="payment-field">Payment Options</div>
        <input type="text" value="" placeholder="How will you pay for services?" />
        <div className="dropdown-content">
            <ul>  {paymentDetails.map((item, index) => {
                return (<li
                    key={index}
                    value={index}
                    // onClick={() => this.chooseItem(label)}
                >
                    <a>{item}</a>
                </li>);
            })}</ul>
        </div>
          
        </>
    )
   
};

export default PaymentOptions;