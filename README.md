# 🎉 Sistema de Gestão de Eventos – Aluguer de Brinquedos

![Laravel](https://img.shields.io/badge/Laravel-FF2D20?style=for-the-badge&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP-777BB4?style=for-the-badge&logo=php&logoColor=white)
![MySQL](https://img.shields.io/badge/MySQL-005C84?style=for-the-badge&logo=mysql&logoColor=white)
![License](https://img.shields.io/badge/License-MIT-green.svg)

> **Descrição:** Sistema web completo para gestão de actividades de aluguer de brinquedos para eventos. Automatiza o processo desde o registo dos brinquedos até à geração de documentos formais (facturas e contratos).

![Demo do Sistema](./public/assets/demo-dashboard.png) 
*(Dica: Substitua este link por um print real do teu sistema)*

---

## 📌 Sobre o Projecto

Desenvolvido para empresas de festas e eventos, este sistema resolve a dor de cabeça da gestão manual de estoque e documentação.

**Público-alvo:**
- 🎪 Empresas de aluguer de brinquedos
- 🎂 Organizadores de eventos infantis
- 🏢 Gestores de actividades empresariais

**Objectivo:** Centralizar a operação, garantir controlo de estoque e profissionalizar a emissão de documentos.

---

## 🚀 Funcionalidades Principais

| Módulo | Funcionalidades |
| :--- | :--- |
| **🧸 Brinquedos** | CRUD completo, definição de preço individual, controlo de estado. |
| **📦 Pacotes** | Agrupamento de brinquedos, preços promocionais de pacote. |
| **👤 Clientes** | Base de dados de clientes, histórico de eventos e consumos. |
| **📅 Eventos** | Agenda de alugueres, associação de cliente + pacote + data. |
| **🧾 Financeiro** | Geração de Facturas, Comprovativos e Contratos em **PDF**. |

---

## 🏗️ Arquitectura do Sistema

O sistema segue o padrão **MVC (Model-View-Controller)** do Laravel:

- **Models:** `Toy`, `Package`, `Client`, `Event`, `Invoice`, `Contract`
- **Views:** Blade Templates com design responsivo (Bootstrap/Tailwind)
- **PDF Engine:** DomPDF para geração dinâmica de documentos
- **Database:** MySQL Relacional

### 📊 Fluxo de Funcionamento

```mermaid
graph LR
    A[Registar Brinquedos] --> B[Criar Pacotes]
    B --> C[Registar Cliente]
    C --> D[Agendar Evento]
    D --> E[Gerar Factura & Contrato]
    E --> F[Imprimir PDF]
