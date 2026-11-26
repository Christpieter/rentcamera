<link rel="preconnect" href="https://fonts.googleapis.com"><link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;800&family=Space+Mono&display=swap" rel="stylesheet">
<style>
:root{--ink:#111;--mut:#6b6b6b;--line:#e6e6e6}
*{box-sizing:border-box}
body{margin:0;background:#fff;color:var(--ink);font-family:'Inter',system-ui,sans-serif}
.mono,.tb,.chip,th,.btn{font-family:'Space Mono',monospace;font-size:12px;text-transform:uppercase;letter-spacing:.02em}
.tb{display:grid;grid-template-columns:1fr auto 1fr;align-items:center;gap:12px;min-height:44px;padding:0 20px;border-bottom:1px solid var(--line);position:sticky;top:0;background:#fff;z-index:20}
.tb a{color:var(--ink);text-decoration:none}.tb nav{display:flex;gap:18px}.tb .l{display:flex;gap:16px;align-items:center}.tb .r{justify-self:end}
.logo{font-family:'Inter';font-weight:800;font-size:20px;text-transform:none}
.chip{background:#efefef;border:0;padding:8px 12px;cursor:pointer;color:var(--ink)}
.hero{position:relative;min-height:68vh;display:grid;place-items:center;overflow:hidden}
.mega{position:absolute;margin:0;font-weight:600;letter-spacing:-.05em;line-height:.9;font-size:clamp(52px,13vw,200px);color:#666;z-index:2;text-shadow:0 2px 24px rgba(255,255,255,.4);white-space:nowrap}
.sec{max-width:1100px;margin:0 auto;padding:0 20px}
.rowh{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;padding:20px 0 10px}
.cells{display:grid;grid-template-columns:repeat(auto-fill,minmax(190px,1fr));border-left:1px solid var(--line);border-top:1px solid var(--line)}
.cell{border-right:1px solid var(--line);border-bottom:1px solid var(--line);padding:14px;min-height:210px;display:flex;flex-direction:column;gap:6px;background:#fff}
.cell .ic{margin:auto;padding:10px 0}
.btn{display:inline-block;background:var(--ink);color:#fff;border:1px solid var(--ink);padding:14px 22px;cursor:pointer;text-decoration:none}
.btn.o{background:#fff;color:var(--ink)}
.auth{display:grid;grid-template-columns:1fr 1fr;min-height:calc(100vh - 45px)}
.auth-l{padding:48px 40px;border-right:1px solid var(--line);display:flex;flex-direction:column;justify-content:space-between;overflow:hidden;gap:24px}
.big{font-size:clamp(44px,7vw,110px);font-weight:600;letter-spacing:-.05em;line-height:.92;color:#666;margin:12px 0}
.auth-f{padding:48px 40px;display:flex;flex-direction:column;justify-content:center;gap:10px;max-width:520px;width:100%}
.auth-f input[type=text],.auth-f input[type=email],.auth-f input[type=password]{width:100%}
.err{color:#b00020;font-size:13px;margin:0}
.pagehead{padding:28px 20px 8px;max-width:1100px;margin:0 auto}
.pagehead h2{font-size:clamp(28px,4vw,48px)!important;font-weight:600!important;letter-spacing:-.04em;color:#666;margin:0}
main table{width:100%;border-collapse:collapse;background:#fff}
main td,main th{padding:12px;border-bottom:1px solid var(--line);text-align:left}
main input,main select,main textarea{border:1px solid #d4d4d4;border-radius:0;padding:10px;background:#fff}
.rounded,.rounded-md{border-radius:0!important}
.shadow{box-shadow:none!important;border:1px solid var(--line)}
.bg-indigo-600,.bg-gray-800{background:var(--ink)!important;color:#fff;font-family:'Space Mono',monospace;font-size:12px;text-transform:uppercase}
.text-blue-600{color:var(--ink)!important;text-decoration:underline}
@media(max-width:760px){.tb{grid-template-columns:1fr auto;padding:8px 14px}.tb nav{grid-column:1/-1;order:3;overflow-x:auto}.auth{grid-template-columns:1fr}.auth-l{border:0;padding:24px 20px}.auth-f{padding:24px 20px}}
@keyframes up{from{opacity:0;transform:translateY(18px)}}
@keyframes fl{50%{transform:translateY(-12px)}}
@keyframes mq{to{transform:translateX(-50%)}}
.hero img{position:relative;z-index:1;animation:fl 6s ease-in-out infinite}
.mega{animation:up .9s both}
.cell{transition:transform .25s,box-shadow .25s;animation:up .6s both}
.cell:nth-child(2){animation-delay:.1s}.cell:nth-child(3){animation-delay:.2s}.cell:nth-child(4){animation-delay:.3s}.cell:nth-child(5){animation-delay:.4s}
.cell:hover{transform:translateY(-4px);box-shadow:0 14px 32px rgba(0,0,0,.08);position:relative;z-index:1}
.cell .ic img{transition:transform .3s}.cell:hover .ic img{transform:scale(1.1) rotate(-4deg)}
.mq{overflow:hidden;border-block:1px solid var(--line);white-space:nowrap;padding:12px 0;font-family:'Space Mono',monospace;font-size:13px}
.mq span{display:inline-block;animation:mq 40s linear infinite}
.st{display:inline-block;padding:3px 8px;border:1px solid var(--ink);font-family:'Space Mono',monospace;font-size:11px;text-transform:uppercase;width:max-content}
.st-pending{background:#fff4cc}.st-approved{background:#d8f5e3}.st-rejected{background:#fde0e0}.st-returned{background:#eee}
.btn{transition:transform .2s,box-shadow .2s}.btn:hover{transform:translate(2px,-2px);box-shadow:-3px 3px 0 var(--mut)}
@media(prefers-reduced-motion:reduce){*{animation:none!important}}
.tabs{display:flex;gap:8px;flex-wrap:wrap;padding:8px 0 4px}
.tab{font-family:'Space Mono',monospace;font-size:12px;text-transform:uppercase;border:1px solid var(--ink);padding:8px 14px;color:var(--ink);text-decoration:none;transition:.2s}
.tab:hover,.tab.on{background:var(--ink);color:#fff}.tab small{opacity:.6;margin-left:6px}
.thumb{background:#f6f6f6;display:grid;place-items:center;height:150px;margin:-14px -14px 6px;overflow:hidden;position:relative}
.thumb>*{transition:transform .3s}.cell:hover .thumb>*{transform:scale(1.1)}
.thumb .tag{position:absolute;top:10px;right:10px;background:var(--ink);color:#fff;padding:3px 8px;font-family:'Space Mono',monospace;font-size:11px;text-transform:uppercase}
.bar{height:4px;background:var(--line)}.bar i{display:block;height:100%;background:var(--ink)}
.price{font-size:22px;font-weight:600;letter-spacing:-.03em}
.desc{font-size:13px;color:var(--mut);min-height:36px;margin:0}
.st-pending_payment,.st-waiting_confirmation{background:#fff4cc}.st-cancelled{background:#eee}.st{max-width:100%;white-space:normal}
.fab{position:fixed;right:max(20px,env(safe-area-inset-right));bottom:max(20px,env(safe-area-inset-bottom));width:56px;height:56px;border-radius:50%;background:var(--ink);color:#fff;display:grid;place-items:center;box-shadow:0 8px 24px rgba(0,0,0,.25);z-index:50;transition:transform .2s}
.fab:hover{transform:translateY(-3px) scale(1.05)}
.fab-n{position:absolute;top:-4px;right:-4px;min-width:20px;height:20px;padding:0 5px;border-radius:10px;background:#e5342b;color:#fff;font:700 11px/20px 'Space Mono',monospace;text-align:center}
</style>
