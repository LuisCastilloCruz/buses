/** Resource budget for owned local inference tests, never a reason to kill other processes. */
export function guardStress({freeBytes,diskBytes,cpuPercent},highCpuSamples=0){
 if(!Number.isFinite(freeBytes)||freeBytes<2.3*1024**3)throw Error('Stress resource stop: RAM below 2.3 GiB');
 if(!Number.isFinite(diskBytes)||diskBytes<8*1024**3)throw Error('Stress resource stop: disk below 8 GiB');
 if(!Number.isFinite(cpuPercent)||cpuPercent<0||cpuPercent>100)throw Error('Stress resource metrics invalid');
 const next=cpuPercent>90?highCpuSamples+1:0;
 if(next>=5)throw Error('Stress resource stop: CPU above 90 percent for five samples');
 return next;
}
