<?php

namespace Prism\Prism\Enums;

enum Provider: string
{
    case Anthropic = 'anthropic';
    case Azure = 'azure';
    case BytePlus = 'byteplus';
    case Cerebras = 'cerebras';
    case DeepSeek = 'deepseek';
    case ElevenLabs = 'elevenlabs';
    case Fireworks = 'fireworks';
    case Gemini = 'gemini';
    case Groq = 'groq';
    case Mistral = 'mistral';
    case Ollama = 'ollama';
    case OpenAI = 'openai';
    case OpenRouter = 'openrouter';
    case VoyageAI = 'voyageai';
    case XAI = 'xai';
}
