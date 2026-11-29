import {localHeadroom} from '../gateway/ollama.mjs';
const end=Date.now()+90000;let reason;while(Date.now()<end){try{await localHeadroom('qwen3:1.7b');process.exit(0)}catch(e){reason=e.message;await new Promise(r=>setTimeout(r,1500));}}
console.error('Inference not started: '+reason);process.exit(2);
