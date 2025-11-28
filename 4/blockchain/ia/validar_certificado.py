from fastapi import FastAPI
from pydantic import BaseModel
import hashlib, json

app = FastAPI()

class Block(BaseModel):
    previous_hash: str
    data: str
    timestamp: float

@app.post("/validate_block")
def validate_block(block: Block):
    recalculated_hash = hashlib.sha256(
        (block.previous_hash + block.data + str(block.timestamp)).encode()
    ).hexdigest()
    return {"calculated_hash": recalculated_hash}
