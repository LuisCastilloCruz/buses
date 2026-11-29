// Synthetic facts for model-selection evaluation; never a native booking backend.
export function response(c,call){
 const p=c.profile,s=c.state.selection||{},facts=c.facts||{},professionals=c.professionals||[{id:1,name:'Ana'},{id:2,name:'Luis'}];
 switch(call?.name){
 case 'greeting':return c.index>0?'\u00bfEn qu\u00e9 puedo ayudarte?':`Hola, soy Recepcion de ${p[1]}. En que puedo ayudarte?`;
 case 'list_services':return `${p[2]}: S/ ${p[3]}. No hay promociones vigentes.`;
 case 'business_info':return `${p[1]} atiende ${facts.hours||'de lunes a viernes de 09:00 a 18:00'}, en ${facts.location||'Avenida Ficticia 100'}.`;
 case 'list_professionals':return 'Puedes consultar por '+professionals.map(x=>x.name).join(' o ')+'.';
 case 'knowledge_search':if(!/cancel|politica|reprogram/i.test(call.arguments.query))return 'No dispongo de una fuente verificada para esa consulta. Puedo derivarte a una persona del equipo.';return `Segun la politica aprobada de ${p[1]}: las cancelaciones y cambios se solicitan con ${facts.notice_hours||24} horas de anticipacion. No hay promociones vigentes. [Fuente: politica-${p[0]} v1]`;
 case 'own_bookings':return 'No hay citas para el cliente ficticio seleccionado.';
 case 'request_summary':{const parts=[];if(s.service_id===1)parts.push(p[2]);const pro=professionals.find(x=>x.id===s.professional_id);if(pro)parts.push('con '+pro.name);if(s.day)parts.push('para '+s.day);if(s.start)parts.push('a las '+s.start);return parts.length?'Tu preferencia es '+parts.join(' ')+'. Todavia no es una reserva.':'Aun falta elegir el servicio. Que necesitas?';}
 case 'availability':c.state.offered=['09:00','10:00'];return `Para ${s.day} hay horarios a las 09:00 y 10:00. Cual prefieres? No se ha reservado.`;
 case 'clarify_selection':return {service:'Que servicio necesitas?',professional:'Con que profesional prefieres atenderte?',day:'Que fecha prefieres?',time:'Que horario de los ofrecidos prefieres?'}[call.arguments.field];
 case 'prepare_booking':return `La solicitud para ${s.day} a las ${s.start} requiere confirmacion explicita. En esta evaluacion no se guarda una cita.`;
 default:return 'Te derivo a una persona del equipo para ayudarte. No se ha confirmado ninguna operacion.';
 }
}
