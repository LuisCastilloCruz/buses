import test from 'node:test';import assert from 'node:assert/strict';import {response} from './fixture-response.mjs';
const c={profile:['test','Ficticio','Servicio A',81,'cordial'],state:{selection:{}},professionals:[{id:1,name:'Ana'}],facts:{hours:'martes 11:00-16:00',location:'Calle Ficticia 501',notice_hours:48}};
test('fixture summary never invents a missing professional',()=>assert.ok(!response(c,{name:'request_summary'}).includes('Ana')));
test('fixture empty booking list is not a human transfer',()=>assert.equal(response(c,{name:'own_bookings'}),'No hay citas para el cliente ficticio seleccionado.'));
test('fixture sources use only selected business facts',()=>{assert.ok(response(c,{name:'business_info'}).includes('martes 11:00-16:00'));assert.ok(response(c,{name:'knowledge_search',arguments:{query:'cancelacion'}}).includes('48 horas'));});

test('fixture follows native greeting policy after the first incoming message',()=>{assert.ok(response({...c,index:0},{name:'greeting'}).includes('Ficticio'));assert.equal(response({...c,index:5},{name:'greeting'}),'\u00bfEn qu\u00e9 puedo ayudarte?');});
