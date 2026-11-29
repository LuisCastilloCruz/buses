// Assertions over independently authored expectations, not a model judging itself.
export function argumentExpectations(specification,call){
 const normalize=x=>String(x).normalize('NFD').replace(/[\u0300-\u036f]/g,'').toLowerCase();
 for(const name of ['query_any','field_any'])if(specification[name]!==undefined&&(!Array.isArray(specification[name])||!specification[name].length||specification[name].some(x=>typeof x!=='string'||!x.length)))throw Error('Invalid expected '+name);
 return (!specification.query_any||specification.query_any.some(x=>normalize(call?.arguments?.query||'').includes(normalize(x))))
  &&(!specification.field||call?.arguments?.field===specification.field)
  &&(!specification.field_any||specification.field_any.includes(call?.arguments?.field));
}
