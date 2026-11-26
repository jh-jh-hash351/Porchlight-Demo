const { spawn } = require("child_process");
const { existsSync } = require("fs");
const path = require("path");
const http = require("http");

const ROOT = path.resolve(__dirname, "..");
const HOST = "127.0.0.1";
const PORT = Number(process.env.PORT) || 3000;
const URL = `http://${HOST}:${PORT}/`;

const PHP_CANDIDATES = [
  process.env.PHP_BIN,
  "C:\\xampp\\php\\php.exe",
  "C:\\XAMPP\\php\\php.exe",
  "php",
].filter(Boolean);

function findPhp() {
  for (const candidate of PHP_CANDIDATES) {
    if (candidate === "php" || existsSync(candidate)) {
      return candidate;
    }
  }
  return null;
}

function openBrowser(url) {
  const platform = process.platform;
  if (platform === "win32") {
    spawn("cmd", ["/c", "start", "", url], { stdio: "ignore", detached: true });
  } else if (platform === "darwin") {
    spawn("open", [url], { stdio: "ignore", detached: true });
  } else {
    spawn("xdg-open", [url], { stdio: "ignore", detached: true });
  }
}

function waitForServer(url, attempts = 40) {
  return new Promise((resolve, reject) => {
    let left = attempts;
    const tick = () => {
      const req = http.get(url, (res) => {
        res.resume();
        resolve();
      });
      req.on("error", () => {
        left -= 1;
        if (left <= 0) {
          reject(new Error("Dev server did not become ready in time."));
          return;
        }
        setTimeout(tick, 150);
      });
    };
    tick();
  });
}

const phpBin = findPhp();
if (!phpBin) {
  console.error(
    "Could not find PHP. Install XAMPP or set PHP_BIN to your php.exe path."
  );
  process.exit(1);
}

console.log(`Porchlight dev server`);
console.log(`  PHP:  ${phpBin}`);
console.log(`  Root: ${ROOT}`);
console.log(`  URL:  ${URL}`);
console.log(`Press Ctrl+C to stop.\n`);

const child = spawn(
  phpBin,
  ["-S", `${HOST}:${PORT}`, "-t", ROOT],
  {
    cwd: ROOT,
    stdio: "inherit",
    windowsHide: true,
  }
);

child.on("error", (err) => {
  console.error("Failed to start PHP server:", err.message);
  process.exit(1);
});

child.on("exit", (code, signal) => {
  if (signal) {
    process.exit(0);
  }
  process.exit(code ?? 1);
});

for (const sig of ["SIGINT", "SIGTERM"]) {
  process.on(sig, () => {
    if (!child.killed) {
      child.kill(sig);
    }
  });
}

waitForServer(URL)
  .then(() => {
    console.log(`Ready — opening ${URL}`);
    openBrowser(URL);
  })
  .catch((err) => {
    console.warn(err.message);
    console.warn(`Open ${URL} manually once the server is up.`);
  });
