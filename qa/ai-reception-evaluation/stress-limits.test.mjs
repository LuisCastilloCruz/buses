import test from 'node:test';import assert from 'node:assert/strict';import {guardStress} from './stress-limits.mjs';
const safe={freeBytes:4*1024**3,diskBytes:12*1024**3,cpuPercent:30};
test('reject unsafe memory, disk and missing metrics without changing thresholds',()=>{assert.throws(()=>guardStress({...safe,freeBytes:2.2*1024**3}));assert.throws(()=>guardStress({...safe,diskBytes:7*1024**3}));assert.throws(()=>guardStress({...safe,cpuPercent:NaN}));assert.equal(guardStress(safe),0);});
test('sustained CPU stops after five high samples, recovery resets counter',()=>{let n=0;for(let i=0;i<4;i++)n=guardStress({...safe,cpuPercent:91},n);assert.equal(n,4);assert.throws(()=>guardStress({...safe,cpuPercent:91},n));assert.equal(guardStress(safe,n),0);});
