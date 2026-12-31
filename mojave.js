(() => {
  const $ = (s) => document.querySelector(".mojave-shell " + s),
    canvas = $("#scene canvas") || document.createElement("canvas"),
    ctx = canvas.getContext("2d"),
    sky = document.createElement("canvas");
  sky.width = 1440;
  sky.height = 420;
  const g = sky.getContext("2d"),
    palettes = [
      [
        "Olive",
        "#0d100a",
        "#343d23",
        "#536333",
        "#798e48",
        "#adbe78",
        "#e2ce90",
      ],
      [
        "Field",
        "#171c11",
        "#39412c",
        "#596448",
        "#7d9060",
        "#c1ca94",
        "#e6ddba",
      ],
      [
        "Night",
        "#080e0c",
        "#193a2b",
        "#266344",
        "#479569",
        "#84ddb0",
        "#c5edc3",
      ],
    ];
  if (!ctx || !g || !$("#tone")) return;
  let mode = 0,
    p,
    seed,
    ride = false,
    park = 1240;
  function rand() {
    seed = (seed * 16807) % 2147483647;
    return seed / 2147483647;
  }
  function landscape() {
    seed = 123;
    p = palettes[mode];
    document.body.style.background = p[1];
    document.body.style.setProperty("--accent", p[5]);
    if ($("#intro .mojave-cursor")) $("#intro .mojave-cursor").style.background = p[4];
    $("#tone").textContent = typeof mojaveWpLabels !== "undefined" ? mojaveWpLabels.palettes[mode] : p[0];
    g.fillStyle = p[1];
    g.fillRect(0, 0, 1440, 420);
    g.font = "16px Menlo,monospace";
    const glyph = (s, x, y, color) => {
      g.fillStyle = p[color];
      g.fillText(s, x, y);
    };
    for (let j = 0; j < 145; j++)
      glyph(
        j % 19 ? "·" : "+",
        rand() * 1420,
        14 + rand() * 204,
        j % 6 ? 2 : 4,
      );
    for (let y = 0; y < 16; y++)
      for (let x = 0; x < 144; x++) {
        let d = Math.hypot(x * 10 - 1010, y * 14 - 140);
        if (d < 96)
          glyph(
            y < 11 ? "█" : y < 13 ? "=" : "-",
            x * 10,
            y * 14 + 14,
            y < 10 ? 6 : 5,
          );
      }
    function ridge(points, base) {
      let k = 0;
      for (let x = 0; x < 144; x++) {
        while (x > points[k + 1][0]) k++;
        let [a, b] = points[k],
          [c, d] = points[k + 1],
          h = Math.round(b + ((d - b) * (x - a)) / (c - a) + rand() * 0.85);
        for (let y = h; y < 26; y++) {
          g.fillStyle = p[1];
          g.fillRect(x * 10, y * 14, 10, 14);
          let depth = y - h,
            v = rand(),
            s =
              depth === 0
                ? d < b
                  ? "/"
                  : d === b
                    ? "_"
                    : "\\"
                : ".:;+x#"[Math.max(0, Math.floor(v * 6 - depth * 0.5))];
          glyph(
            s,
            x * 10,
            y * 14 + 12,
            depth === 0 ? base : Math.max(2, base - 1 - Math.floor(depth / 4)),
          );
        }
      }
    }

    // Distant Strip, partly concealed by the first ridge.
    const towerX = 515;
    g.save();
    g.textAlign = "center";
    g.font = "bold 16px Menlo,monospace";
    for (const [x, y, w] of [
      [414, 166, 23],
      [445, 148, 28],
      [477, 172, 26],
      [552, 155, 27],
      [584, 136, 21],
      [606, 165, 17],
    ]) {
      g.fillStyle = p[2];
      g.fillRect(x - w / 2, y, w, 65);
      for (let j = 0; j < 3; j++)
        for (let k = 0; k < 3; k++)
          if ((x + j * 7 + k) % 3 === 0)
            glyph("·", x + (j - 1) * 7, y + 10 + k * 11, 4);
    }
    const strat = [
      "✦",
      "|",
      "|",
      "┃",
      "_╥_",
      "╭═════╮",
      "╲▓▓▓▓▓╱",
      "╲═══╱",
      "║",
      "║",
      "║",
      "╱║╲",
      "╱ ║ ╲",
      "╱ ║ ╲",
      "╱  ║  ╲",
      "╱  ║  ╲",
    ];
    strat.forEach((row, n) =>
      glyph(
        row,
        towerX,
        16 + n * 12,
        [0, 5, 7].includes(n) ? 6 : n === 6 ? 4 : 5,
      ),
    );
    g.restore();
    ridge(
      [
        [0, 12],
        [11, 9],
        [16, 10],
        [25, 5],
        [30, 5],
        [32, 9],
        [36, 9],
        [39, 12],
        [49, 14],
        [57, 12],
        [61, 13],
        [73, 9],
        [85, 14],
        [96, 16],
        [111, 13],
        [120, 9],
        [127, 11],
        [136, 6],
        [144, 9],
      ],
      4,
    );
    ridge(
      [
        [0, 15],
        [14, 13],
        [29, 17],
        [40, 16],
        [52, 20],
        [65, 17],
        [72, 18],
        [85, 16],
        [92, 19],
        [110, 20],
        [126, 15],
        [144, 12],
      ],
      3,
    );
    ridge(
      [
        [0, 19],
        [22, 22],
        [39, 21],
        [60, 24],
        [80, 22],
        [99, 23],
        [114, 21],
        [128, 22],
        [144, 19],
      ],
      4,
    );
    for (let x = 0; x < 144; x++) {
      glyph("_", x * 10, 365, 4);
      glyph(rand() < 0.3 ? "–" : "·", x * 10, 390 + rand() * 24, 2);
    }
    [
      "    ▄",
      "    █  ▄",
      " ▄  █  █",
      " █  █▄▄█",
      " █▄▄█",
      "    █",
      "    █",
      "   ▄█▄",
    ].forEach((s, i) => glyph(s, 65, 266 + i * 14, 5));
    draw(park);
  }
  function draw(x) {
    ctx.drawImage(sky, 0, 0);
    ctx.save();
    ctx.translate(Math.round(x), 360);
    const line = (color, w, ...pts) => {
      ctx.beginPath();
      ctx.strokeStyle = p[color];
      ctx.lineWidth = w;
      for (let i = 0; i < pts.length; i += 2) ctx.lineTo(pts[i], pts[i + 1]);
      ctx.stroke();
    };
    for (let cx of [-47, 47]) {
      for (let i = 0; i < 12; i++)
        line(
          3,
          2,
          cx,
          -24,
          cx + 21 * Math.cos(i * 0.524),
          -24 + 21 * Math.sin(i * 0.524),
        );
      ctx.beginPath();
      ctx.arc(cx, -24, 21, 0, Math.PI * 2);
      ctx.strokeStyle = p[5];
      ctx.lineWidth = 6;
      ctx.stroke();
    }
    line(
      5,
      5,
      -47,
      -24,
      -21,
      -52,
      0,
      -23,
      -47,
      -24,
      15,
      -23,
      31,
      -59,
      -21,
      -52,
    );
    line(5, 5, 47, -24, 25, -77, 12, -77);
    line(5, 8, -60, -60, -39, -54, -14, -54);
    line(6, 15, -12, -58, 16, -61);
    line(4, 13, -9, -40, 11, -40);
    line(6, 7, 38, -61, 45, -61);
    line(4, 5, -54, -39, -6, -19);
    if (ride) {
      line(5, 9, -14, -54, -5, -86, 20, -73);
      line(5, 15, -17, -55, 1, -42, -9, -24);
      line(6, 18, -1, -97, 10, -97);
      line(1, 5, 4, -98, 14, -98);
      for (let i = 0; i < 6; i++)
        line(3, 2, -80 - i * 9, -8 - i * 4, -100 - i * 10, -8 - i * 4);
    }
    ctx.restore();
  }
  $("#tone").onclick = () => {
    mode = (mode + 1) % 3;
    landscape();
  };
  if ($("#scene"))
    $("#scene").onclick = () => {
      if (ride) return;
      if (matchMedia("(prefers-reduced-motion: reduce)").matches) {
        park = park === 1240 ? 320 : 1240;
        draw(park);
        return;
      }
      ride = true;
      let start = performance.now();
      function frame(t) {
        let f = Math.min(1, (t - start) / 3700),
          x = park + 1660 * (f * f * (3 - 2 * f));
        if (x > 1580) x -= 1660;
        ride = f < 1;
        draw(x);
        if (ride) requestAnimationFrame(frame);
      }
      requestAnimationFrame(frame);
    };
  const time = $("header time");
  function clock() {
    try {
      time.textContent = new Date().toLocaleTimeString("en-GB", {
        timeZone: time.dataset.zone,
      });
    } catch {
      time.textContent = new Date(
        Date.now() + Number(time.dataset.offset) * 1000,
      )
        .toISOString()
        .slice(11, 19);
    }
  }
  try {
    mode = Number(localStorage.mojaveTone) || 0;
    if (!palettes[mode]) mode = 0;
  } catch {}
  $("#tone").addEventListener("click", () => {
    try {
      localStorage.mojaveTone = mode;
    } catch {}
  });
  clock();
  setInterval(clock, 1000);
  landscape();
})();
document.getElementById("portrait")?.addEventListener("click", function () {
  this.setAttribute(
    "aria-pressed",
    String(this.getAttribute("aria-pressed") !== "true"),
  );
});
