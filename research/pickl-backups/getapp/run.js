const fs=require('fs'); const src=fs.readFileSync('logic.js','utf8');
const cases={
 'iPhone Safari':['Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Version/18.0 Mobile/15E148 Safari/604.1',5],
 'iPad (desktop-mode UA)':['Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/605.1.15 Version/18.0 Safari/605.1.15',5],
 'iPhone Gmail in-app':['Mozilla/5.0 (iPhone; CPU iPhone OS 18_0 like Mac OS X) AppleWebKit/605.1.15 Mobile/15E148 GSA/300.0',5],
 'Android Chrome':['Mozilla/5.0 (Linux; Android 14; Pixel 8) AppleWebKit/537.36 Chrome/130.0 Mobile Safari/537.36',5],
 'Mac desktop':['Mozilla/5.0 (Macintosh; Intel Mac OS X 10_15_7) AppleWebKit/537.36 Chrome/130.0 Safari/537.36',0],
 'Windows desktop':['Mozilla/5.0 (Windows NT 10.0; Win64; x64) Chrome/130.0 Safari/537.36',0],
};
for(const [n,[ua,tp]] of Object.entries(cases)){ let out; const window={location:{replace:u=>out=u}}; const navigator={userAgent:ua,maxTouchPoints:tp};
 new Function('window','navigator',src)(window,navigator); console.log(n.padEnd(24),'->',out); }
