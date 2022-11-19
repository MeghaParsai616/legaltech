import React from "react";
import LoaderIcon from "../../../assets/icons/loader.svg";

export default function Loader() {
  return (
    <div data-testid="laoder">
      <div data-testid="laoder-div">
        <LoaderIcon />
        <div>Loading...</div>
      </div>
    </div>
  );
}
