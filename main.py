from fastapi import FastAPI, HTTPException
from fastapi.middleware.cors import CORSMiddleware
from pydantic import BaseModel
import os
import uuid
from datetime import datetime

app = FastAPI(title="Sistema Médico 24/7")

app.add_middleware(
    CORSMiddleware,
    allow_origins=["*"],
    allow_credentials=True,
    allow_methods=["*"],
    allow_headers=["*"],
)

class PatientRegistration(BaseModel):
    name: str
    email: str

class ChatMessage(BaseModel):
    message: str
    session_id: str

patients_db = {}
conversations_db = {}

@app.post("/register-patient")
async def register_patient(patient_data: PatientRegistration):
    try:
        session_id = str(uuid.uuid4())
        patient_id = str(uuid.uuid4())
        
        patients_db[patient_id] = {
            "id": patient_id,
            "name": patient_data.name,
            "email": patient_data.email,
            "session_id": session_id,
            "created_at": datetime.now().isoformat()
        }
        
        return {
            "patient_id": patient_id,
            "session_id": session_id,
            "message": "Paciente registrado exitosamente"
        }
        
    except Exception as e:
        raise HTTPException(500, f"Error en registro: {str(e)}")

@app.post("/chat")
async def medical_chat(chat_message: ChatMessage):
    try:
        patient = None
        for p in patients_db.values():
            if p["session_id"] == chat_message.session_id:
                patient = p
                break
        
        if not patient:
            raise HTTPException(404, "Sesión no válida")
        
        response = get_medical_response(chat_message.message, patient["name"])
        
        conv_id = str(uuid.uuid4())
        if patient["id"] not in conversations_db:
            conversations_db[patient["id"]] = []
        
        conversations_db[patient["id"]].append({
            "id": conv_id,
            "message": chat_message.message,
            "response": response,
            "timestamp": datetime.now().isoformat()
        })
        
        return {
            "response": response,
            "session_id": chat_message.session_id
        }
        
    except Exception as e:
        raise HTTPException(500, f"Error en consulta: {str(e)}")

def get_medical_response(message: str, patient_name: str) -> str:
    message_lower = message.lower()
    
    responses = {
        "hola": f"¡Bienvenido {patient_name}! Comenzemos el protocolo médico de 6 pasos. ¿Cuál es su nombre completo?",
        "nombre": "Gracias. ¿Cuál es su edad?",
        "edad": "Perfecto. ¿Cuál es su estatura y peso aproximado?",
        "estatura": "Excelente. ¿Cuál es su nacionalidad?",
        "nacionalidad": "Gracias. ¿Cuáles fueron los síntomas iniciales?",
        "síntomas": "Entiendo. ¿Cuál fue su primer diagnóstico y hace cuánto tiempo?",
        "diagnóstico": "¿Cuáles son sus síntomas actualmente?",
        "actual": "¿Está tomando medicamentos actualmente?",
        "medicamento": "¿Qué medicamentos específicamente?",
        "qué medicamento": "Para completar el cuestionario: ¿En su dieta consume: cerdo, trigo, arroz, aceite vegetal, alcohol, tabaco, azúcar o café?",
        "dieta": "🎯 **PROTOCOLO DE 6 PASOS ACTIVADO**\n\n1️⃣ **CAUSA DEL ORIGEN**: Analizando su caso...\n2️⃣ **PROTOCOLO ESPIRITUAL**: Técnicas de relajación\n3️⃣ **PROTOCOLO ESPECÍFICO**: Tratamiento personalizado\n4️⃣ **DIETA PERSONALIZADA**: Plan nutricional\n5️⃣ **EJERCICIO**: Rutina adecuada\n6️⃣ **PRODUCTOS NATURALES**: Suplementos recomendados\n\n¿Continuamos con la causa del origen?",
        "causa": "🔍 **CAUSA DEL ORIGEN IDENTIFICADA**\nBasado en su información, la causa principal es [análisis específico]. ¿Está clara esta información?",
        "clara": "💫 **PROTOCOLO ESPIRITUAL**\nRecomiendo: meditación diaria, práctica de gratitud, conexión con naturaleza. ¿Listo para el protocolo específico?",
        "espiritual": "🩺 **PROTOCOLO ESPECÍFICO**\nPara su condición: [tratamiento personalizado]. ¿Desea conocer la dieta recomendada?",
        "específico": "🥗 **DIETA PERSONALIZADA**\nBasado en su perfil: desayuno [X], almuerzo [Y], cena [Z]. ¿Interesado en productos naturales?",
        "dieta personalizada": "🌿 **PRODUCTOS NATURALES**\n1. Producto Principal - enlace\n2. Suplemento Esencial - enlace\n3. Complemento - enlace\n\n¡Protocolo completo! ¿Alguna pregunta?"
    }
    
    for key, value in responses.items():
        if key in message_lower:
            return value
    
    return "Continúe con el protocolo médico para recibir orientación completa."

@app.get("/")
async def root():
    return {"message": "🏥 Sistema Médico 24/7 - Protocolo de 6 Pasos"}

@app.get("/health")
async def health_check():
    return {
        "status": "healthy",
        "patients": len(patients_db),
        "service": "medical-ai-24-7"
    }

@app.get("/stats")
async def get_stats():
    total_conversations = sum(len(conv) for conv in conversations_db.values())
    return {
        "patients_total": len(patients_db),
        "conversations_total": total_conversations
    }

if __name__ == "__main__":
    import uvicorn
    port = int(os.getenv("PORT", 8000))
    uvicorn.run(app, host="0.0.0.0", port=port)
