import React, { useState, useEffect } from "react";
import RandomImg_0 from "../../../../images/RandomImg_0.png";
import RandomImg_1 from "../../../../images/RandomImg_1.png";
import RandomImg_2 from "../../../../images/RandomImg_2.png";
import RandomImg_3 from "../../../../images/RandomImg_3.png";
const RandomImg = () => {
  const [imagUrl, setimageUrl] = useState("");

  useEffect(() => {
    const image = [RandomImg_0, RandomImg_1, RandomImg_2, RandomImg_3];
    const random = Math.floor(Math.random() * image.length);
    setimageUrl(image[random]);
  }, []);

  return (
    <div>
      <img
        alt="Search atlas"
        className="img-fluid"
        data-entity-type="file"
        data-entity-uuid="1bcae258-2933-4d9e-a16b-9332ba58995d"
        src={imagUrl}
      />
    </div>
  );
};

export default RandomImg;
