import React from "react";

const Footer = () => {
  return (
    <>
      <footer className="site-footer">
        <div className="container">
          <div className="footer-main">
            <p className="footer-main-sign-up-text">
              If you would like to learn more about the work that Shatterproof
              does, <a href="#">sign up to get Shatterproof emails</a>.
            </p>
            <div className="footer-main-nav">
              <ul className="navbar-nav">
                <li className="nav-item">
                  <a className="nav-link active" href="#">
                    About ATLAS
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    FAQ
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    Meet the team
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    Types of addiction treatment
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    National principles of care
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    Connect with us
                  </a>
                </li>
                <li className="nav-item">
                  <a className="nav-link" href="#">
                    Privacy policy{" "}
                  </a>
                </li>
              </ul>
            </div>

            <div className="footer-main-text-sub-up">
              <p>
                ATLAS® is a platform run by <strong>Shatterproof</strong>, a
                501(c)(3) nonprofit organization. Tax ID Number: 45-4619712.
              </p>
            </div>

            <div className="footer-main-logo">
              <div className="text-center">
                <img
                  src="https://static.legitscript.com/seals/7468331.png"
                  alt="LegitScript approved"
                  width="140"
                  height="100"
                  border="0"
                />
              </div>
            </div>

            <div className="footer-main-text-sub-bottom">
              <p>
                Disclaimer: By viewing this website you are agreeing to our{" "}
                <a href="/terms-of-service">Terms of Service</a>. The
                information viewed on this site is not intended to be the only
                or primary means for evaluating treatment facilities nor is it
                intended to be relied upon as advice or a recommendation or an
                endorsement about which treatment facilities to use or the
                quality of the medical treatment that a patient will receive
                from a treatment facility or other health care provider.
                Individuals are solely responsible for any and all decisions
                with respect to their medical treatment. Neither ATLAS,{" "}
                <strong>Shatterproof</strong>, nor any affiliates thereof are
                responsible for any damages or costs that may be incurred with
                respect to use of this site. This website is not a referral
                service and is intended for informational purposes only.
              </p>
            </div>
          </div>
        </div>
      </footer>
    </>
  );
};

export default Footer;
