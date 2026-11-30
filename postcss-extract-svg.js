import fs from "fs";
import path from "path";
import crypto from "crypto";

const SVG_DATA_URI = /url\("data:image\/svg\+xml;charset=utf-8,([^"]*)"\)/g;

export default function extractSvg({ dir, urlPrefix, minLength = 4000, keepSelector = /hero/ } = {}) {
  return {
    postcssPlugin: "xpiktech-extract-svg",
    OnceExit(root) {
      root.walkDecls((decl) => {
        if (!decl.value.includes("data:image/svg+xml")) {
          return;
        }

        const selector = decl.parent && decl.parent.selector ? decl.parent.selector : "";

        if (keepSelector.test(selector)) {
          return;
        }

        decl.value = decl.value.replace(SVG_DATA_URI, (match, encoded) => {
          if (encoded.length < minLength) {
            return match;
          }

          let svg;

          try {
            svg = decodeURIComponent(encoded);
          } catch (e) {
            return match;
          }

          const hash = crypto.createHash("md5").update(svg).digest("hex").slice(0, 10);

          fs.mkdirSync(dir, { recursive: true });
          fs.writeFileSync(path.join(dir, `${hash}.svg`), svg);

          return `url("${urlPrefix}${hash}.svg")`;
        });
      });
    },
  };
}

extractSvg.postcss = true;
