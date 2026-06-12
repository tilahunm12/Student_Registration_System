import { useMemo, useState } from 'react';
import { MessageSquare, Send, X } from 'lucide-react';
import apiClient from '../api/axios';
import { useUiPreferences } from '../contexts/UiPreferencesContext';

export default function ChatbotWidget() {
  const { t } = useUiPreferences();
  const [open, setOpen] = useState(false);
  const [question, setQuestion] = useState('');
  const [messages, setMessages] = useState([
    { role: 'assistant', text: t('chatbot.greeting') },
  ]);
  const [loading, setLoading] = useState(false);

  const placeholder = t('chatbot.placeholder');

  const handleSend = async () => {
    if (!question.trim()) {
      return;
    }

    const userMessage = { role: 'user', text: question.trim() };
    setMessages((current) => [...current, userMessage]);
    setQuestion('');
    setLoading(true);

    try {
      const response = await apiClient.post('/chatbot/respond', {
        message: question.trim(),
      });
      const assistantResponse = response.data?.data?.message || t('chatbot.error');

      setMessages((current) => [
        ...current,
        { role: 'assistant', text: assistantResponse },
      ]);
    } catch {
      setMessages((current) => [
        ...current,
        { role: 'assistant', text: t('chatbot.error') },
      ]);
    } finally {
      setLoading(false);
    }
  };

  const chatClasses = useMemo(
    () => (open ? 'chatbot-panel open' : 'chatbot-panel'),
    [open]
  );

  return (
    <div className="chatbot-widget">
      <button
        className="chatbot-toggle"
        type="button"
        onClick={() => setOpen((value) => !value)}
        aria-label="Toggle chatbot"
      >
        <MessageSquare className="chatbot-icon" />
        <span>{t('chatbot.title')}</span>
      </button>

      <aside className={chatClasses}>
        <div className="chatbot-header">
          <div>
            <p className="chatbot-title">{t('chatbot.title')}</p>
            <p className="chatbot-subtitle">{t('chatbot.greeting')}</p>
          </div>
          <button type="button" className="chatbot-close" onClick={() => setOpen(false)}>
            <X className="h-5 w-5" />
          </button>
        </div>

        <div className="chatbot-messages">
          {messages.map((message, index) => (
            <div
              key={`${message.role}-${index}`}
              className={`chatbot-message ${message.role}`}
            >
              <span>{message.text}</span>
            </div>
          ))}
          {loading && <div className="chatbot-message assistant">Typing...</div>}
        </div>

        <div className="chatbot-actions">
          <input
            value={question}
            onChange={(event) => setQuestion(event.target.value)}
            placeholder={placeholder}
            className="chatbot-input"
            onKeyDown={(event) => {
              if (event.key === 'Enter') {
                event.preventDefault();
                handleSend();
              }
            }}
          />
          <button
            type="button"
            className="chatbot-send"
            onClick={handleSend}
            disabled={loading}
          >
            <Send className="h-4 w-4" />
            {t('chatbot.send')}
          </button>
        </div>
      </aside>
    </div>
  );
}
