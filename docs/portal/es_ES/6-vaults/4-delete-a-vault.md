---
id: vaults.delete
title: Eliminar una bóveda
description: Descubra qué se elimina junto con una bóveda, qué conviene comprobar antes y los pasos para eliminarla definitivamente.
slug: eliminar-una-boveda
section: bovedas
last_updated: 2027-01-01
---

# Eliminar una bóveda

Elimine una bóveda que ya no necesita, con todo lo que contiene.

:::warning
Eliminar una bóveda elimina todos los contactos y todos los perfiles que contiene, con todo lo escrito sobre ellos. Nada en Monica restaura una bóveda, así que no se puede deshacer.
:::

## Qué se va con la bóveda

- **Todos los contactos que contiene**, con sus secciones, relaciones, actividades y recordatorios. Sus recordatorios se detienen.
- **Todos los perfiles que contiene**, como sus mascotas.
- **Todos los enlaces para compartir sus contactos.** Quien tenga uno de esos enlaces ya no podrá abrirlo.

Sus otras bóvedas no se ven afectadas, ni tampoco sus plantillas, sus tipos de relación y de actividad o los ajustes de su cuenta.

## Antes de eliminarla

Si quiere conservar a alguien, puede guardarlo antes. En su página, abra el menú junto a **Editar contacto** y elija **Exportar como vCard**. Esto guarda un contacto cada vez como un archivo que su teléfono o su libreta de direcciones pueden leer.

## Eliminar la bóveda

::::steps
:::step title="Abra los ajustes de la bóveda"
En la barra lateral de la bóveda, elija **Ajustes de la bóveda**.
:::

:::step title="Inicie la eliminación"
En **Eliminar esta bóveda**, elija **Eliminar esta bóveda**.

::screenshot{label="El panel Eliminar esta bóveda, que dice que todo lo archivado en la bóveda se elimina con ella y que nada restaura una bóveda" src="1-vaults.settings.index.webp"}
:::

:::step title="Lea la confirmación"
Monica pregunta **¿Eliminar «Work»?**, con el nombre de su bóveda, e indica cuántos contactos se eliminan con ella.
:::

:::step title="Confirme"
Elija **Eliminar la bóveda**. Para no continuar, elija **Conservarla**.
:::
::::

Monica dice **La bóveda está eliminada** y le lleva a su bóveda por defecto, o le devuelve a **Sus bóvedas** si activó la lista de bóvedas.

## Si era su bóveda por defecto

Cuando la bóveda que elimina es la de por defecto, otra de sus bóvedas pasa a serlo y los registros nuevos van allí. La confirmación lo dice antes de que elija.

## Si el botón está atenuado

Mientras la lista de bóvedas está desactivada, como ocurre en una cuenta nueva, su bóveda por defecto no se puede eliminar, porque es adonde Monica le lleva al iniciar sesión. **Eliminar esta bóveda** está atenuado y lo dice. Active **Mostrar la lista de bóvedas** en **Preferencias** y después elimine la bóveda. @doc(account.preferences) explica el ajuste.

## Si era su única bóveda

Una vez activada la lista de bóvedas, puede eliminar su última bóveda. La confirmación le avisa de que su cuenta no contendrá entonces nada. **Sus bóvedas** dice **Aún no hay ninguna bóveda**, y **Crear la primera** empieza una bóveda nueva, que pasa a ser la de por defecto.

## Pasos siguientes

- @doc(vaults.create, "Cree una bóveda") para empezar de nuevo.
- Lea @doc(concepts.model) para saber cómo encajan las bóvedas con el resto de Monica.
