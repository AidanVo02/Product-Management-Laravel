# 07. Tao chatbot ho tro khach hang

## Trang thai
Da co.

## Code nam o dau
- Route: `routes/web.php`
- Controller: `app/Http/Controllers/ChatController.php`
- AI agent: `app/Ai/Agents/SupportBot.php`
- Config AI: `config/ai.php`
- View chat: `resources/views/pages/chat.blade.php`
- Model luu hoi thoai: `app/Models/AgentConversation.php`, `app/Models/AgentConversationMessage.php`

## Flow
1. User da dang nhap mo trang `/chat`.
2. Frontend giai quyet UI bang Alpine JS va goi `POST /chat/send`.
3. `ChatController` validate message.
4. He thong tao hoac lay conversation cua user.
5. Luu tin nhan user vao `AgentConversationMessage`.
6. Goi `SupportBot` de tao cau tra loi.
7. Luu response cua AI vao database va tra JSON ve cho frontend.

## Muon thay doi thi sua khuc nao
- Doi prompt/personality cua AI: `app/Ai/Agents/SupportBot.php`
- Doi cach xu ly request/luu conversation: `app/Http/Controllers/ChatController.php`
- Doi giao dien chat: `resources/views/pages/chat.blade.php`
- Doi model AI mac dinh: `config/ai.php`

## Cach sua theo tung truong hop

- Neu muon chatbot tra loi "dung vai tro" hon:
  - sua chuoi trong `instructions()` cua `SupportBot`
  - co the them cac quy tac nhu "neu khong biet thi noi khong chac"
- Neu muon luu lich su theo tung cuoc chat:
  - xem lai `AgentConversation::firstOrCreate(...)` trong `ChatController`
  - neu muon tao cuoc moi moi lan, thay `firstOrCreate` bang `create`
- Neu muon them nut xoa/doi ten cuoc hoi thoai:
  - them route moi
  - them method moi trong `ChatController`
  - them cot hoac form trong database/view
- Neu muon goi API khac thay Gemini:
  - doi `config('ai.default', 'gemini')` trong `SupportBot`
  - sua `.env` va `config/ai.php`

## Luu y
- Hien tai `messages()` va `tools()` dang rong, nen chatbot moi dung prompt co ban chua co tool nang cao.
- Muon chatbot thong minh hon, can bo sung data toi `SupportBot` hoac them tool/nguon du lieu.
